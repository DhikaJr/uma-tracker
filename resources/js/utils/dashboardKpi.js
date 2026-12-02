import { getEventStatus } from './competitionEventHelper.js';
import { getBannerTickets, getPullCapacity } from './jewelPlannerHelper.js';

const japanDateFormatter = new Intl.DateTimeFormat('en', {
    timeZone: 'Asia/Tokyo',
    calendar: 'gregory',
    numberingSystem: 'latn',
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
});

export function getJapanDateKey(date = new Date()) {
    const parts = Object.fromEntries(japanDateFormatter.formatToParts(date).map(({ type, value }) => [type, value]));
    return `${parts.year.padStart(4, '0')}-${parts.month}-${parts.day}`;
}

function nonNegativeInteger(value) {
    if (typeof value !== 'number' && typeof value !== 'string') return 0;

    const integer = Math.trunc(Number(value));
    return Number.isSafeInteger(integer) ? Math.max(0, integer) : 0;
}

export function calculateCurrentGachaCapacity(config) {
    const freeCarats = nonNegativeInteger(config?.free_carats);
    const paidCarats = nonNegativeInteger(config?.paid_carats);
    const characterTickets = nonNegativeInteger(config?.character_tickets);
    const supportTickets = nonNegativeInteger(config?.support_tickets);
    const totalCarats = freeCarats + paidCarats;
    const target = config?.target_banner_type;
    const targetBannerType = target === 'support' || target === 'all' ? target : 'character';
    const usableTickets = getBannerTickets(targetBannerType, characterTickets, supportTickets);

    return {
        freeCarats,
        paidCarats,
        totalCarats,
        characterTickets,
        supportTickets,
        targetBannerType,
        usableTickets,
        totalPulls: getPullCapacity(totalCarats, usableTickets),
    };
}

export function selectFeaturedEvent(events, today = getJapanDateKey()) {
    return events.find(event => getEventStatus(event, today).status === 'ongoing')
        ?? events.find(event => getEventStatus(event, today).status === 'upcoming')
        ?? events[0]
        ?? null;
}
