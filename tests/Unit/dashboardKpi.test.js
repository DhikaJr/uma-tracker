import assert from 'node:assert/strict';
import test from 'node:test';
import { createElement } from 'react';
import { renderToStaticMarkup } from 'react-dom/server';
import { createServer } from 'vite';
import { getEventStatus } from '../../resources/js/utils/competitionEventHelper.js';
import { calculateCurrentGachaCapacity, getJapanDateKey, selectFeaturedEvent } from '../../resources/js/utils/dashboardKpi.js';
import { getBannerTickets, getPullCapacity } from '../../resources/js/utils/jewelPlannerHelper.js';

const holdings = {
    free_carats: '53776',
    paid_carats: 0,
    character_tickets: '8',
    support_tickets: 4,
};

test('current capacity counts the tickets eligible for each Planner target', () => {
    for (const [target, expectedTickets, expectedPulls] of [
        ['character', 8, 366],
        ['support', 4, 362],
        ['all', 12, 370],
    ]) {
        const capacity = calculateCurrentGachaCapacity({ ...holdings, target_banner_type: target });
        assert.equal(capacity.totalCarats, 53776);
        assert.equal(capacity.targetBannerType, target);
        assert.equal(capacity.usableTickets, expectedTickets);
        assert.equal(capacity.totalPulls, expectedPulls);
        assert.equal(capacity.usableTickets, getBannerTickets(target, 8, 4));
        assert.equal(capacity.totalPulls, getPullCapacity(53776, capacity.usableTickets));
    }
});

test('free and paid Carat both contribute to the capacity', () => {
    const capacity = calculateCurrentGachaCapacity({ ...holdings, free_carats: 134, paid_carats: '17' });
    assert.equal(capacity.freeCarats, 134);
    assert.equal(capacity.paidCarats, 17);
    assert.equal(capacity.totalCarats, 151);
    assert.equal(capacity.totalPulls, getPullCapacity(151, 8));
});

test('absent, invalid, negative and fractional holdings are normalized safely', () => {
    assert.deepEqual(calculateCurrentGachaCapacity({
        free_carats: null, paid_carats: '-100', character_tickets: '', support_tickets: '4 invalid', target_banner_type: 'all',
    }), {
        freeCarats: 0, paidCarats: 0, totalCarats: 0, characterTickets: 0, supportTickets: 0,
        targetBannerType: 'all', usableTickets: 0, totalPulls: 0,
    });
    const normalized = calculateCurrentGachaCapacity({ free_carats: '151.5', paid_carats: Infinity, character_tickets: 2.9 });
    assert.equal(normalized.totalCarats, 151);
    assert.equal(normalized.usableTickets, 2);
    assert.equal(normalized.totalPulls, 3);
    assert.equal(calculateCurrentGachaCapacity(null).totalPulls, 0);
});

test('featured event prefers ongoing, then upcoming, then the first chronological entry', () => {
    const today = '2026-12-02';
    const past = { id: 1, start_date: '2026-11-18' };
    const ongoing = { id: 2, start_date: '2026-11-30' };
    const upcoming = { id: 3, start_date: '2026-12-21' };
    assert.equal(selectFeaturedEvent([past, upcoming, ongoing], today), ongoing);
    assert.equal(selectFeaturedEvent([past, upcoming], today), upcoming);
    assert.equal(selectFeaturedEvent([past], today), past);
    assert.equal(selectFeaturedEvent([], today), null);
});

test('the Japan date rolls over at midnight in Tokyo', () => {
    assert.equal(getJapanDateKey(new Date('2026-12-20T14:59:59Z')), '2026-12-20');
    assert.equal(getJapanDateKey(new Date('2026-12-20T15:00:00Z')), '2026-12-21');
});

test('featured event selection and status transition on the Japan date', ({ mock }) => {
    mock.timers.enable({ apis: ['Date'], now: Date.parse('2026-12-20T14:59:59Z') });
    const previous = { id: 1, start_date: '2026-12-14' };
    const next = { id: 2, start_date: '2026-12-21' };
    const events = [previous, next];

    assert.equal(selectFeaturedEvent(events), previous);
    const upcoming = getEventStatus(next, getJapanDateKey());
    assert.equal(upcoming.status, 'upcoming');
    assert.equal(upcoming.diffDays, 1);

    mock.timers.setTime(Date.parse('2026-12-20T15:00:00Z'));
    assert.equal(selectFeaturedEvent(events), next);
    assert.equal(getEventStatus(next, getJapanDateKey()).status, 'ongoing');
});

test('Dashboard shows four actionable KPIs and keeps SSR and total pulls in rarity analytics', async () => {
    const vite = await createServer({
        configFile: false, appType: 'custom', server: { middlewareMode: true, watch: null, ws: false },
    });
    try {
        const { default: DashboardView } = await vite.ssrLoadModule('/resources/js/components/DashboardView.jsx');
        const html = renderToStaticMarkup(createElement(DashboardView, {
            summaryData: {
                gacha: { active_pity: 42, total_pulls: 250, ssr_count: 8, ssr_rate: 3.2 },
                career: { monthly_fans: 1200000 },
            },
            setActiveTab: () => {},
        }));
        const hero = html.match(/<section aria-label="Ringkasan utama Dasbor"[^>]*>(.*?)<\/section>/s)?.[1];
        assert.ok(hero);
        assert.deepEqual([...hero.matchAll(/<h2[^>]*>(.*?)<\/h2>/g)].map(match => match[1]), [
            'Kapasitas Gacha', 'Pity Aktif (Spark)', 'Event Berikutnya', 'Fans Bulanan (Career Run Lokal)',
        ]);
        assert.match(hero, /Memuat kapasitas/);
        assert.match(hero, /Memuat jadwal/);
        assert.doesNotMatch(hero, /Hit Rate SSR|Total Tarikan|15\.000 Carat/);

        const rarity = html.match(/<section aria-labelledby="dashboard-rarity-heading"[^>]*>(.*?)<\/section>/s)?.[1];
        assert.ok(rarity);
        for (const text of ['Performa SSR', '3.20%', '8 SSR / 250 tarikan', '+0.20%', 'Standar 3.0%', 'Premium 4.5%', 'Semua', 'Total Tarikan']) {
            assert.ok(rarity.includes(text), text);
        }
    } finally {
        await vite.close();
    }
});
