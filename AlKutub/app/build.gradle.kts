import java.util.regex.Pattern

plugins {
    alias(libs.plugins.android.application)
    alias(libs.plugins.kotlin.android)
    alias(libs.plugins.kotlin.compose)
    alias(libs.plugins.googleGmsGoogleServices)
    alias(libs.plugins.firebase.crashlytics)
    alias(libs.plugins.hilt.android)
    alias(libs.plugins.ksp)
}

fun normalizeAppUrl(raw: String?): String? =
    raw?.trim()?.removeSuffix("/")?.takeIf { it.isNotEmpty() }

val laravelAppUrl = normalizeAppUrl(project.findProperty("alkutub.laravel.app.url") as String?)
val expectedFirebaseProjectId =
    (project.findProperty("alkutub.firebase.project.id") as String?)?.trim().orEmpty()

val googleServicesFile = file("google-services.json")
val firebaseProjectIdFromJson = if (googleServicesFile.exists()) {
    val json = googleServicesFile.readText()
    Pattern.compile("\"project_id\"\\s*:\\s*\"([^\"]+)\"")
        .matcher(json)
        .let { matcher ->
            if (matcher.find()) matcher.group(1) else ""
        }
} else {
    ""
}

if (expectedFirebaseProjectId.isNotEmpty() &&
    firebaseProjectIdFromJson.isNotEmpty() &&
    expectedFirebaseProjectId != firebaseProjectIdFromJson
) {
    logger.warn(
        "Firebase project mismatch: gradle alkutub.firebase.project.id=$expectedFirebaseProjectId " +
            "vs google-services.json=$firebaseProjectIdFromJson"
    )
}

val resolvedFirebaseProjectId = firebaseProjectIdFromJson.ifEmpty { expectedFirebaseProjectId }

fun apiUrlsFor(baseUrl: String): Triple<String, String, String> {
    val root = baseUrl.removeSuffix("/")
    return Triple(
        "$root/api/v1/",
        "$root/",
        "$root/storage/"
    )
}

val debugBaseUrl = laravelAppUrl ?: "http://10.0.2.2:8000"
val releaseBaseUrl = laravelAppUrl ?: "https://your-domain.com"

if (laravelAppUrl == null) {
    logger.lifecycle(
        "alkutub.laravel.app.url kosong — debug memakai 10.0.2.2. " +
            "Sinkronkan: cd ../al-kutub && ./scripts/sync-mobile-from-laravel.sh"
    )
} else {
    logger.lifecycle("Laravel APP_URL untuk Android: $laravelAppUrl")
}

val (debugApi, debugWeb, debugImage) = apiUrlsFor(debugBaseUrl)
val (releaseApi, releaseWeb, releaseImage) = apiUrlsFor(releaseBaseUrl)

android {
    namespace = "com.example.al_kutub"
    compileSdk = 35

    defaultConfig {
        applicationId = "com.example.al_kutub"
        minSdk = 26
        targetSdk = 35
        versionCode = 1
        versionName = "1.0"

        testInstrumentationRunner = "androidx.test.runner.AndroidJUnitRunner"
        buildConfigField("String", "FIREBASE_PROJECT_ID", "\"$resolvedFirebaseProjectId\"")
    }

    buildTypes {
        getByName("debug") {
            isMinifyEnabled = false
            isShrinkResources = false
            buildConfigField("String", "BASE_API_URL", "\"$debugApi\"")
            buildConfigField("String", "BASE_WEB_URL", "\"$debugWeb\"")
            buildConfigField("String", "BASE_IMAGE_URL", "\"$debugImage\"")
            buildConfigField("String", "LARAVEL_APP_URL", "\"$debugBaseUrl\"")
        }
        release {
            isMinifyEnabled = false
            proguardFiles(
                getDefaultProguardFile("proguard-android-optimize.txt"),
                "proguard-rules.pro"
            )
            buildConfigField("String", "BASE_API_URL", "\"$releaseApi\"")
            buildConfigField("String", "BASE_WEB_URL", "\"$releaseWeb\"")
            buildConfigField("String", "BASE_IMAGE_URL", "\"$releaseImage\"")
            buildConfigField("String", "LARAVEL_APP_URL", "\"$releaseBaseUrl\"")
        }
    }
    compileOptions {
        sourceCompatibility = JavaVersion.VERSION_17
        targetCompatibility = JavaVersion.VERSION_17
    }
    kotlinOptions {
        jvmTarget = "17"
    }
    buildFeatures {
        compose = true
        viewBinding = true
        buildConfig = true
    }
    buildToolsVersion = "35.0.0"
    repositories {
        google()
        mavenCentral()
        mavenLocal()
    }
}

dependencies {

    implementation(libs.androidx.core.ktx)
    implementation(libs.androidx.lifecycle.runtime.ktx)
    implementation(libs.androidx.activity.compose)
    implementation(platform(libs.androidx.compose.bom))
    implementation(libs.androidx.ui)
    implementation(libs.androidx.ui.graphics)
    implementation(libs.androidx.ui.tooling.preview)
    implementation(libs.androidx.material3)
    implementation(libs.firebase.firestore.ktx)
    implementation(libs.androidx.appcompat)
    implementation(libs.material)
    implementation(libs.androidx.activity)
    implementation(libs.androidx.constraintlayout)
    implementation(libs.androidx.work.runtime.ktx)
    testImplementation(libs.junit)
    androidTestImplementation(libs.androidx.junit)
    androidTestImplementation(libs.androidx.espresso.core)
    androidTestImplementation("androidx.test:rules:1.6.1")
    androidTestImplementation(platform(libs.androidx.compose.bom))
    androidTestImplementation(libs.androidx.ui.test.junit4)
    debugImplementation(libs.androidx.ui.tooling)
    debugImplementation(libs.androidx.ui.test.manifest)
    implementation(libs.androidx.navigation.compose)
    implementation(libs.androidx.lifecycle.runtime.compose)
    implementation("com.squareup.retrofit2:retrofit:2.11.0")
    implementation("com.squareup.retrofit2:converter-gson:2.11.0")
    implementation("com.squareup.okhttp3:logging-interceptor:5.0.0-alpha.14")
    implementation(platform(libs.firebase.bom))
    implementation(libs.firebase.firestore.ktx)
    implementation(libs.firebase.messaging.ktx)
    implementation("com.google.firebase:firebase-analytics")
    implementation("com.google.firebase:firebase-crashlytics-ktx")
    implementation("androidx.lifecycle:lifecycle-viewmodel-ktx:2.6.1")
    implementation("androidx.compose.material:material-icons-core:1.7.3")
    implementation("androidx.compose.material:material-icons-extended:1.7.3")
    implementation("io.coil-kt:coil-compose:2.3.0")
    implementation(libs.hilt.android)
    ksp(libs.hilt.compiler)
    implementation(libs.androidx.hilt.navigation.compose)
    implementation(libs.androidx.room.runtime)
    implementation(libs.androidx.room.ktx)
    ksp(libs.androidx.room.compiler)
    implementation("androidx.security:security-crypto:1.1.0-alpha06")
    implementation("com.tom-roush:pdfbox-android:2.0.27.0")
    implementation("com.airbnb.android:lottie-compose:6.0.0")
    implementation("androidx.datastore:datastore-preferences:1.0.0")
    implementation(libs.androidx.core.splashscreen)
    implementation("com.google.android.gms:play-services-auth:21.2.0")
}
