# Design: UI Fixes & Google Sign-In

## 1. Navbar Color Fix

### Root Cause
`BottomNav.kt` menggunakan `SharedColors.TealDark` (#007265) untuk warna aktif, tapi tema app menggunakan hijau gelap (#1B5E3B). Warna teal tidak konsisten dengan header/button di seluruh app.

### Solution
Ganti warna active state di `BottomNavItem` agar menggunakan warna hijau tema app:

```kotlin
// Warna baru untuk navbar
private val NavActiveColor = Color(0xFF1B5E3B)       // Hijau gelap (sama dengan header)
private val NavActiveBackground = Color(0xFFE8F5E9)  // Hijau sangat muda untuk background
private val NavActiveBorder = Color(0xFF1B5E3B).copy(alpha = 0.25f)
private val NavInactiveColor = Color(0xFF8B8070)     // Abu-abu muted
```

Tambahkan animasi scale pada icon:
```kotlin
val iconSize by animateDpAsState(
    targetValue = if (isActive) 24.dp else 20.dp,
    animationSpec = spring(stiffness = Spring.StiffnessMediumLow)
)
```

---

## 2. Loading Screen Animation

### Approach
Buat `SplashScreen.kt` sebagai Composable screen yang ditampilkan sebelum navigasi ke Login/Home. Tidak menggunakan Lottie (tidak ada file animasi), melainkan Compose animation API.

### Animation Sequence
1. **0ms - 300ms**: Background gradient fade in
2. **200ms - 700ms**: Logo scale dari 0.3f → 1f + alpha 0 → 1 (spring animation)
3. **500ms - 900ms**: Teks "Al-Kutub" slide dari y+30dp → 0 + alpha 0 → 1
4. **700ms - 1100ms**: Tagline fade in
5. **1800ms**: Navigate ke Login/Home

### Implementation
- Tambah `AppScreen.Splash` di `AppScreen.kt`
- Buat `SplashScreen.kt` composable
- Update `MainActivity.kt` untuk start dari Splash jika belum ada session, atau langsung Home jika sudah login
- Gunakan `LaunchedEffect` + `delay` untuk timing

### Screen Design
```
Background: Gradient #1B5E3B → #2D7A52 → #1A4A30
Center:
  [Logo al_kutub_symbol 80dp]
  [Teks "Al-Kutub" bold 32sp white]
  [Teks "Plat Form Kitab Ulama Digital" 14sp white 70%]
Bottom:
  [Teks "بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيم" gold]
```

---

## 3. Google Sign-In Fix

### Root Cause
Error `redirect_uri_mismatch` terjadi karena tidak ada implementasi Google Sign-In di Android. Backend Laravel menggunakan Socialite (web OAuth flow dengan redirect URI), tapi Android harus menggunakan **Google Sign-In SDK** yang menghasilkan `id_token` tanpa redirect URI.

### Architecture

```
LoginScreen
    ↓ (klik tombol Google)
Google Sign-In SDK (native picker)
    ↓ (id_token)
LoginViewModel.loginWithGoogle(idToken)
    ↓
GoogleAuthRepository.loginWithGoogle(idToken)
    ↓ POST /api/v1/auth/google/token
Backend Laravel (verifikasi id_token via Google API)
    ↓ (token + user data)
SessionManager.saveToken()
    ↓
HomeScreen
```

### Backend Endpoint
Backend perlu endpoint baru: `POST /api/v1/auth/google/token`
- Request body: `{ "id_token": "..." }`
- Response: sama dengan `LoginResponse` (token, user data)

**Catatan**: Endpoint ini berbeda dari `/auth/google/callback` yang digunakan Socialite untuk web. Backend perlu menambahkan route ini untuk mobile.

### Dependencies
Tambah di `build.gradle.kts`:
```kotlin
implementation("com.google.android.gms:play-services-auth:21.2.0")
```

### Web Client ID
Di `strings.xml`:
```xml
<string name="web_client_id">79836603929-1do9uj6tet32s85tra7pj2kpi8tn81g3.apps.googleusercontent.com</string>
```

### New Files
1. `GoogleAuthRepository.kt` - Data layer untuk Google auth
2. Update `ApiService.kt` - Tambah endpoint `loginWithGoogleToken`
3. Update `LoginViewModel.kt` - Tambah `loginWithGoogle()`
4. Update `LoginScreen.kt` - Tambah tombol Google
5. Update `Screen.kt` - Handle Google Sign-In launcher
6. Update `strings.xml` - Tambah web_client_id

### Google Sign-In Button Design
```
[G logo] Masuk dengan Google
Border: #E8E3D5, Background: White, Text: #1A2E1A
```
