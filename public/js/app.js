// SPIRUTWIN — Laravel front-end glue script
(function () {
  const f = (n) => new Intl.NumberFormat('id-ID').format(n);

  /* ---------- Jam & tanggal live (selalu mengikuti tanggal perangkat, WIB) ---------- */
  function tickClock() {
    const now = new Date();
    const clockEl = document.getElementById('liveClock');
    const dateEl = document.getElementById('liveDate');
    if (clockEl) {
      clockEl.textContent = new Intl.DateTimeFormat('id-ID', {
        hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false, timeZone: 'Asia/Jakarta',
      }).format(now) + ' WIB';
    }
    if (dateEl) {
      dateEl.textContent = new Intl.DateTimeFormat('id-ID', {
        day: '2-digit', month: 'short', year: 'numeric', timeZone: 'Asia/Jakarta',
      }).format(now);
    }
  }
  tickClock();
  setInterval(tickClock, 1000);

  /* ---------- Menu mobile & toast ---------- */
  document.querySelector('.mobile-menu')?.addEventListener('click', () => {
    document.querySelector('.sidebar').classList.toggle('open');
  });

  function toast(message) {
    let t = document.querySelector('.toast');
    if (!t) {
      t = document.createElement('div');
      t.className = 'toast';
      document.body.appendChild(t);
    }
    t.textContent = message;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2500);
  }
  window.spiruToast = toast;

  document.querySelector('[data-refresh]')?.addEventListener('click', () => {
    toast('Memperbarui data sensor…');
    pollRealtime(true);
  });

  /* ---------- Polling realtime ke database (MySQL via /api/realtime) ---------- */
  const REALTIME_URL = document.body.dataset.realtimeUrl || '/api/realtime';
  let realtimeTimer = null;

  function applyRealtime(data) {
    const conn = document.getElementById('connStatus');
    if (conn) conn.textContent = '● Terhubung';

    const badge = document.getElementById('navAlertBadge');
    if (badge) {
      badge.textContent = data.alerts_count;
      badge.hidden = data.alerts_count === 0;
    }

    data.kolams.forEach((k) => {
      document.querySelectorAll(`[data-live-kolam="${k.kode}"]`).forEach((el) => {
        const field = el.dataset.liveField;
        let val = k[field];
        if (val === undefined) return;
        if (field === 'cahaya' || field === 'tds') val = f(val);
        if (field === 'status') {
          el.textContent = '● ' + val;
          el.className = el.className.replace(/\b(good|warn)\b/g, '') + (val === 'Optimal' ? ' good' : ' warn');
        } else {
          el.textContent = val;
        }
      });
    });
  }

  function pollRealtime(manual = false) {
    fetch(REALTIME_URL)
      .then((r) => r.json())
      .then((data) => {
        applyRealtime(data);
        if (manual) toast('Data sensor berhasil diperbarui · ' + data.server_time);
      })
      .catch(() => {
        const conn = document.getElementById('connStatus');
        if (conn) conn.textContent = '● Terputus';
      });
  }

  if (document.querySelector('[data-live-kolam]') || document.getElementById('navAlertBadge')) {
    pollRealtime();
    realtimeTimer = setInterval(pollRealtime, 8000);
  }

  /* ---------- Cuaca (Open-Meteo, langsung dari browser) ---------- */
  const WEATHER_LOCATION = { latitude: 1.36, longitude: 109.31, name: 'Sambas, Kalimantan Barat' };
  let lastWeather = null;

  function weatherInfo(code) {
    if (code === 0) return ['☀', 'Cerah'];
    if (code <= 3) return ['⛅', 'Berawan'];
    if (code <= 48) return ['🌫', 'Kabut'];
    if (code <= 57) return ['🌦', 'Gerimis'];
    if (code <= 67) return ['🌧', 'Hujan'];
    if (code <= 77) return ['❄', 'Salju'];
    if (code <= 82) return ['🌧', 'Hujan deras'];
    return ['⛈', 'Badai petir'];
  }
  const windDirection = (deg) => ['Utara', 'Timur Laut', 'Timur', 'Tenggara', 'Selatan', 'Barat Daya', 'Barat', 'Barat Laut'][Math.round(deg / 45) % 8];
  const wibTime = () => new Intl.DateTimeFormat('en-GB', { hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Jakarta', hour12: false }).format(new Date()) + ' WIB';

  function weatherMarkup(data) {
    const c = data.current, icon = weatherInfo(c.weather_code), daily = data.daily;
    return `<div class="weather-current"><span class="weather-icon">${icon[0]}</span><div><strong>${Math.round(c.temperature_2m)}°C</strong><b>${icon[1]}</b><small>Terasa seperti ${Math.round(c.apparent_temperature)}°C</small></div><div class="weather-metrics"><span>Kelembapan <b>${c.relative_humidity_2m}%</b></span><span>Angin <b>${(c.wind_speed_10m / 3.6).toFixed(1)} m/s</b></span><span>Arah <b>${windDirection(c.wind_direction_10m)}</b></span><span>Peluang hujan <b>${Math.round(daily.precipitation_probability_max[0])}%</b></span></div></div><div class="forecast-title">Prakiraan Cuaca</div><div class="forecast-days">${daily.time.slice(0, 5).map((day, i) => { const info = weatherInfo(daily.weather_code[i]); const label = i === 0 ? 'Hari ini' : i === 1 ? 'Besok' : new Intl.DateTimeFormat('id-ID', { weekday: 'short', timeZone: 'Asia/Jakarta' }).format(new Date(`${day}T12:00:00`)); return `<div><span>${label}</span><b>${info[0]}</b><strong>${Math.round(daily.temperature_2m_max[i])}°/${Math.round(daily.temperature_2m_min[i])}°</strong><small>${Math.round(daily.precipitation_probability_max[i])}%</small></div>`; }).join('')}</div><p class="weather-updated">Terakhir diperbarui: ${wibTime()}</p>`;
  }

  function fetchWeatherData() {
    const card = document.querySelector('.weather-info');
    if (!card) return;
    const content = card.querySelector('#weatherContent');
    if (!lastWeather) content.textContent = 'Memuat data cuaca...';
    const params = new URLSearchParams({
      latitude: WEATHER_LOCATION.latitude, longitude: WEATHER_LOCATION.longitude,
      current: 'temperature_2m,relative_humidity_2m,apparent_temperature,precipitation,rain,weather_code,cloud_cover,wind_speed_10m,wind_direction_10m',
      daily: 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max,precipitation_sum',
      timezone: 'Asia/Jakarta', forecast_days: '5',
    });
    fetch(`https://api.open-meteo.com/v1/forecast?${params}`)
      .then((r) => { if (!r.ok) throw new Error('Weather API gagal: ' + r.status); return r.json(); })
      .then((data) => {
        if (!data.current || !data.daily || data.daily.time.length < 5) throw new Error('Respons tidak lengkap');
        lastWeather = data;
        content.innerHTML = weatherMarkup(data);
      })
      .catch(() => {
        content.innerHTML = lastWeather
          ? weatherMarkup(lastWeather) + '<p class="weather-error">Data cuaca terbaru sementara tidak tersedia. Menampilkan data valid terakhir.</p>'
          : '<p class="weather-error">Data cuaca sementara tidak tersedia.</p>';
      });
  }

  const weatherCard = document.querySelector('.weather-info');
  if (weatherCard) {
    weatherCard.innerHTML = `<div class="panel-title"><div><h2>Kondisi Cuaca Saat Ini</h2><p>${WEATHER_LOCATION.name}</p></div><button class="detail-btn" id="refreshWeather" type="button">↻ Perbarui</button></div><div id="weatherContent" class="weather-loading">Memuat data cuaca...</div>`;
    document.getElementById('refreshWeather').addEventListener('click', fetchWeatherData);
    fetchWeatherData();
    setInterval(fetchWeatherData, 10 * 60 * 1000);
  }

  /* ---------- Pilih kolam (dropdown) → reload halaman dengan ?kolam= ---------- */
  document.querySelector('#pick')?.addEventListener('change', (e) => {
    const url = new URL(window.location.href);
    url.searchParams.set('kolam', e.target.value);
    window.location.href = url.toString();
  });

  /* ---------- Filter analisis (rentang & parameter) ---------- */
  document.querySelector('#applyChart')?.addEventListener('click', () => {
    const url = new URL(window.location.href);
    const range = document.querySelector('#range')?.value;
    if (range) url.searchParams.set('range', range);
    window.location.href = url.toString();
  });

  /* ---------- Riwayat: filter via AJAX tanpa reload ---------- */
  const filterBtn = document.querySelector('#filterHistory');
  if (filterBtn) {
    const doFilter = () => {
      const kolam = document.querySelector('#historyPond')?.value || 'all';
      const dari = document.querySelector('#historyStart')?.value || '';
      const sampai = document.querySelector('#historyEnd')?.value || '';
      const url = new URL(window.location.origin + '/riwayat/filter');
      url.searchParams.set('kolam', kolam);
      if (dari) url.searchParams.set('dari', dari);
      if (sampai) url.searchParams.set('sampai', sampai);
      fetch(url).then((r) => r.text()).then((html) => {
        document.querySelector('#historyBody').innerHTML = html;
      });
    };
    filterBtn.addEventListener('click', doFilter);
    document.querySelector('#resetHistory')?.addEventListener('click', () => {
      document.querySelector('#historyPond').value = 'all';
      document.querySelector('#historyStart').value = '';
      document.querySelector('#historyEnd').value = '';
      doFilter();
    });
  }

  /* ---------- Sensor Simulator: kirim sampel ke database via AJAX ---------- */
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
  let simTimer = null;

  function sendSimulatorSample() {
    const kolam = document.querySelector('#simPond').value;
    const scenario = document.querySelector('#simScenario').value;

    fetch('/simulator/send', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' },
      body: JSON.stringify({ kolam, scenario }),
    })
      .then((r) => r.json())
      .then((data) => {
        document.querySelector('#simStatusText').textContent = 'RUNNING';
        document.querySelector('#simResponse').textContent = data.status;
        document.querySelector('#simLastSent').textContent = data.sent_at;
        document.querySelector('#simReadingGrid').innerHTML = `
          <span>Suhu <b>${data.reading.suhu}°C</b></span>
          <span>pH <b>${data.reading.ph}</b></span>
          <span>Cahaya <b>${f(data.reading.cahaya)} lux</b></span>
          <span>Kekeruhan <b>${data.reading.kekeruhan} NTU</b></span>
          <span>TDS <b>${f(data.reading.tds)} ppm</b></span>`;
        const logTable = document.querySelector('#simLogBody');
        if (logTable) {
          const row = document.createElement('tr');
          row.innerHTML = `<td>${data.sent_at}</td><td>${data.kolam}</td><td>${data.reading.ph}</td><td>${data.reading.suhu}°C</td><td>SENT</td>`;
          logTable.prepend(row);
        }
      })
      .catch(() => {
        document.querySelector('#simResponse').textContent = 'FAILED — cek koneksi server';
      });
  }

  document.querySelector('#startSimulator')?.addEventListener('click', function () {
    const interval = +document.querySelector('#simInterval').value;
    this.disabled = true;
    document.querySelector('#stopSimulator').disabled = false;
    document.querySelector('#simPond').disabled = true;
    document.querySelector('#simScenario').disabled = true;
    sendSimulatorSample();
    simTimer = setInterval(sendSimulatorSample, interval);
  });

  document.querySelector('#stopSimulator')?.addEventListener('click', function () {
    clearInterval(simTimer);
    this.disabled = true;
    document.querySelector('#startSimulator').disabled = false;
    document.querySelector('#simPond').disabled = false;
    document.querySelector('#simScenario').disabled = false;
    document.querySelector('#simStatusText').textContent = 'STOPPED';
    toast('Simulator dihentikan.');
  });
})();
