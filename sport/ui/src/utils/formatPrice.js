const EUROPEAN_REGIONS = new Set([
  "AT",
  "BE",
  "BG",
  "CH",
  "CY",
  "CZ",
  "DE",
  "DK",
  "EE",
  "ES",
  "FI",
  "FR",
  "GB",
  "GR",
  "HR",
  "HU",
  "IE",
  "IS",
  "IT",
  "LI",
  "LT",
  "LU",
  "LV",
  "MT",
  "NL",
  "NO",
  "PL",
  "PT",
  "RO",
  "SE",
  "SI",
  "SK"
]);

const NORTH_AMERICAN_REGIONS = new Set(["US", "CA", "MX"]);

const normalizeLocale = (locale) => {
  if (typeof locale !== "string" || locale.trim() === "") {
    return "en-US";
  }

  return locale.replace("_", "-");
};

export const formatPrice = (value, locale) => {
  const normalizedLocale = normalizeLocale(locale);
  const region = normalizedLocale.split("-")[1]?.toUpperCase();
  const isEuropean = region ? EUROPEAN_REGIONS.has(region) : false;
  const isNorthAmerican = region ? NORTH_AMERICAN_REGIONS.has(region) : false;

  const currency = isEuropean ? "EUR" : isNorthAmerican ? "USD" : "USD";

  return new Intl.NumberFormat(normalizedLocale, {
    style: "currency",
    currency,
    currencyDisplay: "symbol"
  }).format(value);
};
