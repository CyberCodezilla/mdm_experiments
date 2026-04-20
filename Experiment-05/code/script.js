const weatherForm = document.getElementById("weather-form");
const cityInput = document.getElementById("city-input");
const statusText = document.getElementById("status");
const weatherResult = document.getElementById("weather-result");

const resultCity = document.getElementById("result-city");
const resultTemp = document.getElementById("result-temp");
const resultHumidity = document.getElementById("result-humidity");
const resultCondition = document.getElementById("result-condition");

const weatherCodeMap = {
  0: "Clear sky",
  1: "Mainly clear",
  2: "Partly cloudy",
  3: "Overcast",
  45: "Fog",
  48: "Depositing rime fog",
  51: "Light drizzle",
  53: "Moderate drizzle",
  55: "Dense drizzle",
  56: "Light freezing drizzle",
  57: "Dense freezing drizzle",
  61: "Slight rain",
  63: "Moderate rain",
  65: "Heavy rain",
  66: "Light freezing rain",
  67: "Heavy freezing rain",
  71: "Slight snowfall",
  73: "Moderate snowfall",
  75: "Heavy snowfall",
  77: "Snow grains",
  80: "Slight rain showers",
  81: "Moderate rain showers",
  82: "Violent rain showers",
  85: "Slight snow showers",
  86: "Heavy snow showers",
  95: "Thunderstorm",
  96: "Thunderstorm with slight hail",
  99: "Thunderstorm with heavy hail"
};

weatherForm.addEventListener("submit", async (event) => {
  event.preventDefault();

  const city = cityInput.value.trim();
  if (!city) return;

  statusText.textContent = "Fetching weather data...";
  weatherResult.classList.add("hidden");

  try {
    const geoUrl = `https://geocoding-api.open-meteo.com/v1/search?name=${encodeURIComponent(city)}&count=1`;
    const geoResponse = await fetch(geoUrl);
    if (!geoResponse.ok) {
      throw new Error("Could not fetch location details.");
    }

    const geoData = await geoResponse.json();
    if (!geoData.results || geoData.results.length === 0) {
      throw new Error("City not found. Please try another city name.");
    }

    const location = geoData.results[0];
    const weatherUrl = `https://api.open-meteo.com/v1/forecast?latitude=${location.latitude}&longitude=${location.longitude}&current=temperature_2m,relative_humidity_2m,weather_code`;
    const weatherResponse = await fetch(weatherUrl);
    if (!weatherResponse.ok) {
      throw new Error("Could not fetch weather data.");
    }

    const weatherData = await weatherResponse.json();
    const current = weatherData.current;

    resultCity.textContent = `${location.name}, ${location.country}`;
    resultTemp.textContent = `${current.temperature_2m} ${weatherData.current_units.temperature_2m}`;
    resultHumidity.textContent = `${current.relative_humidity_2m} ${weatherData.current_units.relative_humidity_2m}`;
    resultCondition.textContent = weatherCodeMap[current.weather_code] || `Code ${current.weather_code}`;

    weatherResult.classList.remove("hidden");
    statusText.textContent = "Weather loaded successfully.";
  } catch (error) {
    statusText.textContent = error.message;
  }
});
