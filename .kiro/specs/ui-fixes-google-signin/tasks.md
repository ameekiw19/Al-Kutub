# Tasks: UI Fixes & Google Sign-In

## Task 1: Fix Navbar Colors
- [x] 1.1 Update `BottomNav.kt` - ganti warna active dari `SharedColors.TealDark` ke `Color(0xFF1B5E3B)`, update background active ke `Color(0xFFE8F5E9)`, update border active ke `Color(0xFF1B5E3B).copy(alpha = 0.25f)`, tambah animasi `animateDpAsState` untuk icon size (20dp → 24dp saat active)

## Task 2: Create Splash Screen Animation
- [x] 2.1 Update `AppScreen.kt` - tambah `object Splash : AppScreen("splash_screen")`
- [x] 2.2 Buat `SplashScreen.kt` di `ui/screens/` - full screen composable dengan gradient background hijau, animasi logo (scale + alpha), animasi teks "Al-Kutub" (slide + alpha), animasi tagline (alpha), teks arab di bawah, auto-navigate setelah 2 detik via `LaunchedEffect`
- [x] 2.3 Update `Screen.kt` - tambah composable route untuk `AppScreen.Splash.route` yang memanggil `SplashScreen`
- [x] 2.4 Update `MainActivity.kt` - ubah `startDestination` agar selalu mulai dari `AppScreen.Splash.route`, dan pass `isLoggedIn` ke SplashScreen via navigation argument atau shared state

## Task 3: Implement Google Sign-In
- [x] 3.1 Update `build.gradle.kts` - tambah dependency `implementation("com.google.android.gms:play-services-auth:21.2.0")`
- [x] 3.2 Update `strings.xml` - tambah `<string name="web_client_id">79836603929-1do9uj6tet32s85tra7pj2kpi8tn81g3.apps.googleusercontent.com</string>`
- [x] 3.3 Update `ApiService.kt` - tambah endpoint `@POST("auth/google/token") suspend fun loginWithGoogleToken(@Body request: GoogleTokenRequest): Response<LoginResponse>` dan buat data class `GoogleTokenRequest(val id_token: String)`
- [x] 3.4 Buat `GoogleAuthRepository.kt` di `data/repository/` - inject `ApiService` dan `SessionManager`, fungsi `suspend fun loginWithGoogle(idToken: String): Result<LoginResponse>`
- [x] 3.5 Update `LoginViewModel.kt` - inject `GoogleAuthRepository`, tambah fungsi `fun loginWithGoogle(idToken: String, onSuccess: () -> Unit)` dengan loading/error state handling
- [x] 3.6 Update `LoginScreen.kt` - tambah parameter `onGoogleSignIn: () -> Unit`, tambah `GoogleSignInButton` composable (border putih, logo Google dari drawable atau teks "G", teks "Masuk dengan Google"), letakkan di antara divider "atau" dan link "Daftar"
- [x] 3.7 Update `Screen.kt` - di composable Login, tambah `rememberLauncherForActivityResult` untuk Google Sign-In, buat `GoogleSignInClient` dengan `webClientId` dari strings.xml, pass `onGoogleSignIn` lambda ke `LoginScreen`
