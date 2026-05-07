// Weather configurations
const weatherTypes = {
    sunny: {
        name: 'Sunny',
        icon: '☀️',
        bgClass: 'weather-sunny',
        elements: ['sun']
    },
    cloudy: {
        name: 'Cloudy',
        icon: '☁️',
        bgClass: 'weather-cloudy',
        elements: ['cloud1', 'cloud2', 'cloud3']
    },
    rainy: {
        name: 'Rainy',
        icon: '🌧️',
        bgClass: 'weather-rainy',
        elements: ['rain']
    },
    windy: {
        name: 'Windy',
        icon: '💨',
        bgClass: 'weather-windy',
        elements: ['wind']
    },
    cold: {
        name: 'Cold',
        icon: '❄️',
        bgClass: 'weather-cold',
        elements: ['snow']
    },
    thunder: {
        name: 'Thunder',
        icon: '⛈️',
        bgClass: 'weather-thunder',
        elements: ['lightning', 'cloud2', 'cloud3']
    },
    storm: {
        name: 'Storm',
        icon: '🌪️',
        bgClass: 'weather-storm',
        elements: ['thunder', 'wind', 'cloud1', 'cloud2']
    },
    snow: {
        name: 'Snow',
        icon: '🌨️',
        bgClass: 'weather-snow',
        elements: ['snow']
    }
};

let currentWeather = 'sunny';
let cityLightsInterval = null;

// Toggle sidebar
function toggleSidebar() {
    const sidebar = document.getElementById('weatherSidebar');
    if (sidebar.classList.contains('expanded')) {
        sidebar.classList.remove('expanded');
        sidebar.classList.add('collapsed');
        localStorage.setItem('sidebarCollapsed', 'true');
    } else {
        sidebar.classList.remove('collapsed');
        sidebar.classList.add('expanded');
        localStorage.setItem('sidebarCollapsed', 'false');
    }
}

// Create weather elements
function createWeatherElements(weather) {
    const container = document.querySelector('.weather-bg');
    if (!container) return;
    
    // Clear existing elements
    const existingElements = container.querySelectorAll('.sun, .cloud, .rain, .snow, .lightning, .thunder, .wind-line, .moon, .star');
    existingElements.forEach(el => el.remove());
    
    const config = weatherTypes[weather];
    if (!config) return;
    
    config.elements.forEach(element => {
        if (element === 'sun') {
            const sun = document.createElement('div');
            sun.className = 'sun';
            container.appendChild(sun);
        }
        else if (element === 'cloud1' || element === 'cloud2' || element === 'cloud3') {
            const cloud = document.createElement('div');
            cloud.className = `cloud ${element}`;
            container.appendChild(cloud);
        }
        else if (element === 'rain') {
            for (let i = 0; i < 80; i++) {
                const rain = document.createElement('div');
                rain.className = 'rain';
                rain.style.left = Math.random() * 100 + '%';
                rain.style.animationDuration = Math.random() * 1 + 0.5 + 's';
                rain.style.animationDelay = Math.random() * 5 + 's';
                container.appendChild(rain);
            }
        }
        else if (element === 'snow') {
            for (let i = 0; i < 40; i++) {
                const snow = document.createElement('div');
                snow.className = 'snow';
                snow.style.left = Math.random() * 100 + '%';
                snow.style.animationDuration = Math.random() * 3 + 2 + 's';
                snow.style.animationDelay = Math.random() * 5 + 's';
                container.appendChild(snow);
            }
        }
        else if (element === 'lightning') {
            const lightning = document.createElement('div');
            lightning.className = 'lightning';
            container.appendChild(lightning);
        }
        else if (element === 'thunder') {
            const thunder = document.createElement('div');
            thunder.className = 'thunder';
            container.appendChild(thunder);
        }
        else if (element === 'wind') {
            for (let i = 0; i < 12; i++) {
                const wind = document.createElement('div');
                wind.className = 'wind-line';
                wind.style.top = Math.random() * 100 + '%';
                wind.style.width = Math.random() * 100 + 50 + 'px';
                wind.style.animationDuration = Math.random() * 2 + 1 + 's';
                wind.style.animationDelay = Math.random() * 5 + 's';
                container.appendChild(wind);
            }
        }
    });
    
    // Create moon and stars only for night weather (cold, thunder, storm)
    if (weather === 'cold' || weather === 'thunder' || weather === 'storm') {
        // Create moon
        const moon = document.createElement('div');
        moon.className = 'moon';
        container.appendChild(moon);
        
        // Create stars
        for (let i = 1; i <= 8; i++) {
            const star = document.createElement('div');
            star.className = `star star-${i}`;
            container.appendChild(star);
        }
    }
}

// Update city lights animation
function updateCityLights() {
    // Clear existing interval if any
    if (cityLightsInterval) {
        clearInterval(cityLightsInterval);
    }
    
    const windows = document.querySelectorAll('.building-window');
    
    // Only run animation for night weather types
    if (currentWeather === 'cold' || currentWeather === 'thunder' || currentWeather === 'storm') {
        cityLightsInterval = setInterval(() => {
            windows.forEach((window, index) => {
                // Random twinkling effect
                if (Math.random() > 0.7) {
                    window.style.background = `rgba(255, ${200 + Math.random() * 55}, ${100 + Math.random() * 155}, 0.9)`;
                    window.style.transform = 'scale(1.2)';
                    setTimeout(() => {
                        window.style.transform = 'scale(1)';
                    }, 200);
                } else {
                    window.style.background = `rgba(255, 220, 150, 0.7)`;
                }
            });
        }, 1500);
    } else {
        // Reset windows to normal for sunny/cloudy
        windows.forEach(window => {
            window.style.background = `rgba(255, 220, 150, 0.7)`;
            window.style.transform = 'scale(1)';
        });
    }
}

// Change weather
function changeWeather(weather) {
    const container = document.querySelector('.weather-bg');
    if (!container) return;
    
    // Update current weather
    currentWeather = weather;
    
    // Remove all weather classes
    Object.keys(weatherTypes).forEach(type => {
        container.classList.remove(weatherTypes[type].bgClass);
    });
    
    // Add new weather class
    container.classList.add(weatherTypes[weather].bgClass);
    
    // Update active button
    document.querySelectorAll('.weather-icon-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.weather === weather) {
            btn.classList.add('active');
        }
    });
    
    // Recreate elements (this will also create moon/stars for night weather)
    createWeatherElements(weather);
    
    // Update city lights animation
    updateCityLights();
    
    // Save to localStorage
    localStorage.setItem('preferredWeather', weather);
    
    // Add console log for debugging
    console.log('Weather changed to:', weather);
}

// Initialize weather background
function initWeather() {
    // Check sidebar state
    const sidebar = document.getElementById('weatherSidebar');
    if (sidebar) {
        const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        
        if (isCollapsed) {
            sidebar.classList.add('collapsed');
            sidebar.classList.remove('expanded');
        } else {
            sidebar.classList.add('expanded');
            sidebar.classList.remove('collapsed');
        }
    }
    
    // Load saved weather
    const savedWeather = localStorage.getItem('preferredWeather');
    if (savedWeather && weatherTypes[savedWeather]) {
        changeWeather(savedWeather);
    } else {
        changeWeather('sunny');
    }
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', initWeather);