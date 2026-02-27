const userLocation = document.getElementById("userLocation"),
    // converter = document.getElementById("converter"), <--- REMOVED
    weatherIcon = document.querySelector(".weatherIcon"),
    temperature = document.querySelector(".temperature"),
    feelsLike = document.querySelector(".feelsLike"),
    description = document.querySelector(".description"),
    date = document.querySelector(".date"),
    city = document.querySelector(".city"),
    HValue = document.getElementById("HValue"),
    WValue = document.getElementById("WValue"),
    SRValue = document.getElementById("SRValue"),
    SSValue = document.getElementById("SSValue"),
    CValue = document.getElementById("CValue"),
    UVValue = document.getElementById("UVValue"),
    PValue = document.getElementById("PValue"),
    // NEW: Select both forecast containers
    HourlyForecast = document.querySelector(".HourlyForecast"), 
    DailyForecast = document.querySelector(".DailyForecast"); 

const API_KEY = "547777862fa85e39c14282cdff387735";
const CURRENT_WEATHER_ENDPOINT = `https://api.openweathermap.org/data/2.5/weather?appid=${API_KEY}&units=metric&q=`;
const FORECAST_ENDPOINT = `https://api.openweathermap.org/data/2.5/forecast?appid=${API_KEY}&units=metric&q=`;

userLocation.addEventListener('keydown', (event) => {
    // Check if the pressed key is 'Enter'
    if (event.key === 'Enter') {
        findUserLocation();
    }
});

function convertUnixToTime(unixTimestamp, timezoneOffset) {
    const localTime = new Date((unixTimestamp + timezoneOffset) * 1000);
    const hours = localTime.getUTCHours().toString().padStart(2, '0');
    const minutes = localTime.getUTCMinutes().toString().padStart(2, '0');
    return `${hours}:${minutes}`;
}

function findUserLocation() {
    // Clear both forecast containers
    HourlyForecast.innerHTML = "";
    DailyForecast.innerHTML = "";

    fetch(CURRENT_WEATHER_ENDPOINT + userLocation.value)
        .then(response => response.json())
        .then(data => {
            console.log("Current Weather Data:", data);
            const sunriseLocal = convertUnixToTime(data.sys.sunrise, data.timezone);
            const sunsetLocal = convertUnixToTime(data.sys.sunset, data.timezone);
            SRValue.textContent = sunriseLocal;
            SSValue.textContent = sunsetLocal;
            WValue.textContent = `${data.wind.speed} km/h`;
            PValue.textContent = `${data.main.pressure} hPa`;
            HValue.textContent = `${data.main.humidity}%`;
            CValue.textContent = `${data.clouds.all}%`;
            // UV Index fix: The current weather endpoint does not provide a UV index. 
            UVValue.textContent = 'N/A'; 
            weatherIcon.src = `https://openweathermap.org/img/wn/${data.weather[0].icon}@2x.png`;
            temperature.textContent = `${Math.round(data.main.temp)}°C`;
            feelsLike.textContent = `Feels like: ${Math.round(data.main.feels_like)}°C`;
            description.textContent = data.weather[0].description;
            date.textContent = new Date().toLocaleDateString("en-US", {
                weekday: 'long',
                month: 'long',
                day: "numeric"
            });
            city.textContent = data.name;
        })
        .catch(error => {
            console.error("Error fetching current weather data:", error);
            alert("Failed to fetch current weather data. Please check the city name and your internet connection.");
        });

    fetch(FORECAST_ENDPOINT + userLocation.value)
        .then(response => response.json())
        .then(data => {
            console.log("Forecast Data (3-hour intervals):", data);
            
            // --- 1. 24-Hour Hourly Forecast (First 8 intervals) ---
            const hourlyData = data.list.slice(0, 8); 

            hourlyData.forEach(item => {
                const hourTime = new Date(item.dt * 1000).toLocaleTimeString("en-US", {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true 
                });

                let div = document.createElement("div");
                
                // Displaying time, icon, description, and temperature
                div.innerHTML = `<p>${hourTime}</p>`;
                div.innerHTML += `<img src="https://openweathermap.org/img/wn/${item.weather[0].icon}@2x.png" />`;
                div.innerHTML += `<p class="forecast-desc">${item.weather[0].description}</p>`;
                div.innerHTML += `<span>${Math.round(item.main.temp)}°C</span>`;
                
                HourlyForecast.append(div);
            });

            // --- 2. 5-Day Daily Forecast ---
            const dailyForecasts = {};
            data.list.forEach(item => {
                // Aggregate data by day of the week abbreviation
                const day = new Date(item.dt * 1000).toLocaleDateString("en-US", {
                    weekday: "short"
                });

                if (!dailyForecasts[day]) {
                    dailyForecasts[day] = {
                        temps: [],
                        weather: item.weather[0],
                        dt: item.dt,
                    };
                }
                dailyForecasts[day].temps.push(item.main.temp_max, item.main.temp_min);
            });

            const forecastDays = Object.keys(dailyForecasts);
            const todayAbbr = new Date().toLocaleDateString("en-US", { weekday: "short" });
            
            // Determine the starting index: Skip the first aggregated day if it's the current day.
            let startIndex = 0;
            if (forecastDays.length > 0 && forecastDays[0] === todayAbbr) {
                startIndex = 1; 
            }

            // Loop through the next 5 days for the 5-day forecast section
            for (let i = startIndex; i < startIndex + 5 && i < forecastDays.length; i++) {
                const day = forecastDays[i];
                const daily = dailyForecasts[day];
                const maxTemp = Math.max(...daily.temps);
                const minTemp = Math.min(...daily.temps);

                let div = document.createElement("div");
                
                div.innerHTML = `<p>${day}</p>`;
                div.innerHTML += `<img src="https://openweathermap.org/img/wn/${daily.weather.icon}@2x.png" />`;
                div.innerHTML += `<p class="forecast-desc">${daily.weather.description}</p>`;
                div.innerHTML += `<span><span>${Math.round(maxTemp)}°C</span>&nbsp;&nbsp;<span>${Math.round(minTemp)}°C</span></span>`;
                DailyForecast.append(div);
            }
        })
        .catch(error => {
            console.error("Error fetching forecast data:", error);
            alert("Failed to fetch forecast data. Please check the city name and your internet connection.");
        });
}