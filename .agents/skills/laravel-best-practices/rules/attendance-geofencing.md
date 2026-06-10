# Attendance & Geofencing System Guidelines

This project implements a secure, location-aware **Employee Attendance** system using geographic geofencing coordinates, shift schedules, and dynamic map tracking.

Future code modifications or additions in this domain must follow these rules.

---

## 1. Timezone and Timing Checks
* **Timezone Setting**: The application relies on the **`Asia/Jakarta`** timezone (UTC+7). Always perform time comparisons against local Jakarta time.
* **Lateness Check-In**: Lateness is calculated against the contract's `checkin_end` time. If the current time is past `checkin_end`, the attendance status is marked as `'late'`, otherwise `'ontime'`.
* **Early Check-Out**: Checking out prior to the contract's `checkout_time` requires the user to input a mandatory `early_leaving_reason`. The status must be stored as `'early_leaving'`. Normal check-outs at or after `checkout_time` do not require a reason and are marked as `'normal'`.

---

## 2. Geofencing Coordinates & Haversine Formula
* **Location settings**: Global office coordinates (`office_latitude`, `office_longitude`, `office_radius`) are fetched from the `settings` database table using the `SettingService`.
* **WFO Contracts**: Location radius checks must apply only to **WFO (Work From Office)** contracts. If the user's location is outside the allowed radius (in meters), check-in/out requests must be rejected.
* **WFH & WFA Bypass**: Location checking must be completely bypassed for **WFH (Work From Home)** and **WFA (Work From Anywhere)** contract types.
* **Haversine Distance**: Always calculate coordinates distance using the Haversine formula on both backend (PHP in `AttendanceService`) and frontend (Javascript in Blade views).

---

## 3. Leaflet.js Mapping and Frontend Layout
* **Mapping Library**: Use **Leaflet.js** for rendering maps in Blade views, pulling the CSS and JS assets via the official CDN.
* **Static CSS Height Bug**: Because the template styles are pre-compiled and purged (`tailwind.output.css`), always declare explicit inline styles for the map container (e.g., `style="height: 300px; width: 100%; position: relative;"`) to prevent zero-height rendering issues.
* **Leaflet Racing Conditions**: When page assets load asynchronously, Alpine.js may initialize before Leaflet's `L` variable is fully defined. Always check if `L` is defined in `initMap()` and add a retry/re-check step inside `updateMapLocation()` or on click events.
* **Automatic Redraw**: Always call `map.invalidateSize()` after initializing the map or updating bounds (`fitBounds()`) to force Leaflet to recalculate container dimensions and draw tiles properly.
