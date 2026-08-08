const decimalPlaces = {
    USD: 2, EUR: 2, GBP: 2, JPY: 0, CNY: 2, KRW: 0,
    IDR: 2, MYR: 2, SGD: 2, THB: 2, VND: 0, PHP: 2,
    AUD: 2, NZD: 2, CAD: 2, CHF: 2, INR: 2, PKR: 2,
    BRL: 2, MXN: 2, TRY: 2, RUB: 2, ZAR: 2, EGP: 2,
    SAR: 2, AED: 2, BHD: 3, KWD: 3, OMR: 3, JOD: 3,
    ILS: 2, HKD: 2, TWD: 2, NGN: 2, BDT: 2, LKR: 2,
    BYN: 2, UAH: 2, PLN: 2, CZK: 2, DKK: 2, SEK: 2,
    NOK: 2, HUF: 2, RON: 2, BGN: 2, ALL: 2, MAD: 2,
    DZD: 2, TND: 2, ARS: 2, CLP: 0, COP: 2, PEN: 2,
    UYU: 2, CRC: 2, KZT: 2, UZS: 2, GEL: 2, AZN: 2,
};

export const currencyDecimalPlaces = decimalPlaces;

export const formatCurrency = (amount, currency, locale = 'en') => {
    const safeLocale = String(locale).replace('_', '-');
    return new Intl.NumberFormat(safeLocale, {
        style: 'currency',
        currency,
        minimumFractionDigits: decimalPlaces[currency] ?? 2,
        maximumFractionDigits: decimalPlaces[currency] ?? 2,
    }).format(amount);
};