package com.example.al_kutub.ui.screens
import androidx.compose.animation.*
import androidx.compose.animation.core.tween
import androidx.compose.animation.core.FastOutSlowInEasing
import androidx.compose.foundation.background
import androidx.compose.foundation.border
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.layout.offset
import androidx.compose.foundation.layout.statusBarsPadding
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.LazyRow
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.foundation.text.BasicTextField
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.ArrowForward
import androidx.compose.material.icons.automirrored.filled.MenuBook
import androidx.compose.material.icons.automirrored.filled.TrendingUp
import androidx.compose.material.icons.filled.Book
import androidx.compose.material.icons.filled.Notifications
import androidx.compose.material.icons.filled.Search
import androidx.compose.material.icons.filled.Star
import androidx.compose.material.icons.filled.PlayArrow
import androidx.compose.material.icons.filled.Edit
import androidx.compose.material3.Card
import androidx.compose.material3.CardDefaults
import androidx.compose.material3.LinearProgressIndicator
import androidx.compose.material3.CircularProgressIndicator
import androidx.compose.material3.HorizontalDivider
import androidx.compose.material3.Icon
import androidx.compose.material3.Surface
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.collectAsState
import androidx.compose.runtime.getValue
import androidx.compose.runtime.setValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.clip
import androidx.compose.ui.draw.shadow
import androidx.compose.ui.graphics.Brush
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.layout.ContentScale
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.style.TextOverflow
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.hilt.navigation.compose.hiltViewModel
import androidx.navigation.NavController
import coil.compose.AsyncImage
import com.example.al_kutub.api.ApiConfig
import com.example.al_kutub.model.UiKitab
import com.example.al_kutub.model.MutiaraHikmah
import com.example.al_kutub.ui.navigation.AppScreen
import com.example.al_kutub.ui.viewmodel.HomeViewModel
import com.example.al_kutub.utils.SessionManager
import java.text.SimpleDateFormat
import java.util.Date
import java.util.Locale

private val HomeBackground = Color(0xFFFAFAF5)
private val HomeHeaderStart = Color(0xFF1B5E3B)
private val HomeHeaderMid = Color(0xFF2D7A52)
private val HomeHeaderEnd = Color(0xFF1A4A30)
private val HomeGold = Color(0xFFC8A951)
private val HomePrimary = Color(0xFF1A2E1A)
private val HomeSecondary = Color(0xFF6B5E4E)
private val HomeMuted = Color(0xFF8B8070)
private val HomeBorder = Color(0xFFE8E3D5)

@Composable
fun HomeScreen(
    navController: NavController,
    viewModel: HomeViewModel = hiltViewModel()
) {
    val kitabList by viewModel.kitabList.collectAsState()
    val recommendations by viewModel.recommendations.collectAsState()
    val loading by viewModel.loading.collectAsState()
    val errorMessage by viewModel.errorMessage.collectAsState()
    val mutiaraQuotes by viewModel.mutiaraQuotes.collectAsState()

    val context = LocalContext.current
    val sessionManager = remember(context) { SessionManager.getInstance(context) }
    var username by remember { mutableStateOf(sessionManager.getUsername().orEmpty().ifBlank { "Sahabat" }) }
    var profilePicture by remember { mutableStateOf(sessionManager.getProfilePicture()) }

    val lifecycleOwner = androidx.lifecycle.compose.LocalLifecycleOwner.current
    LaunchedEffect(lifecycleOwner) {
        lifecycleOwner.lifecycle.addObserver(androidx.lifecycle.LifecycleEventObserver { _, event ->
            if (event == androidx.lifecycle.Lifecycle.Event.ON_RESUME) {
                username = sessionManager.getUsername().orEmpty().ifBlank { "Sahabat" }
                profilePicture = sessionManager.getProfilePicture()
            }
        })
    }

    LaunchedEffect(Unit) {
        viewModel.loadKitab()
    }

    val books = remember(kitabList) { kitabList }
    val popularBooks = remember(books) { books.sortedByDescending { it.views }.take(8) }
    val categories = remember(books) { books.map { it.kategori }.filter { it.isNotBlank() }.distinct().take(8) }
    val featuredBook = remember(popularBooks, books) { popularBooks.firstOrNull() ?: books.firstOrNull() }
    val listPreview = remember(books) { books.take(6) }

    val dateText = remember {
        SimpleDateFormat("EEEE, d MMMM", Locale("id", "ID")).format(Date())
    }

    LazyColumn(
        modifier = Modifier
            .fillMaxSize()
            .background(HomeBackground),
        contentPadding = PaddingValues(bottom = 100.dp)
    ) {
        item {
            HomeHeader(
                username = username,
                profilePicture = profilePicture,
                dateText = dateText,
                totalBooks = books.size,
                totalCategories = categories.size,
                totalReaders = books.sumOf { it.views },
                onOpenSearch = { navController.navigate(AppScreen.Search.createRoute()) },
                onNotificationsClick = { navController.navigate(AppScreen.Notifications.route) },
                onProfileClick = { navController.navigate(AppScreen.Account.route) }
            )
        }

        item {
            MutiaraHikmahCard(quotes = mutiaraQuotes)
        }

        item {
            val historiesState by viewModel.historiesState.collectAsState()
            when (val state = historiesState) {
                is com.example.al_kutub.data.repository.HistoriesState.Success -> {
                    val rawHistories = state.data.raw_histories
                    val latestRead = rawHistories.firstOrNull()
                    if (latestRead != null && latestRead.kitab != null) {
                        LanjutkanMembacaCard(
                            historyItem = latestRead,
                            onClick = {
                                navController.navigate("${AppScreen.KitabDetail.route}/${latestRead.kitab_id}")
                            }
                        )
                    }
                }
                else -> {}
            }
        }

        item {
            if (loading) {
                Box(
                    modifier = Modifier
                        .fillMaxWidth()
                        .padding(28.dp),
                    contentAlignment = Alignment.Center
                ) {
                    CircularProgressIndicator(color = HomeHeaderStart)
                }
            } else if (!errorMessage.isNullOrBlank() && books.isEmpty()) {
                ErrorBanner(
                    message = errorMessage ?: "Gagal memuat kitab",
                    onRetry = { viewModel.loadKitab() }
                )
            }
        }

        featuredBook?.let { featured ->
            item {
                FeaturedBanner(
                    book = featured,
                    onReadNow = { navController.navigate("${AppScreen.KitabDetail.route}/${featured.idKitab}") }
                )
            }
        }

        if (recommendations.isNotEmpty()) {
            item {
                SectionHeader(
                    icon = Icons.Default.Star,
                    title = "Rekomendasi Untukmu",
                    actionLabel = "",
                    onActionClick = { }
                )
            }

            item {
                LazyRow(
                    modifier = Modifier.fillMaxWidth(),
                    contentPadding = PaddingValues(horizontal = 20.dp),
                    horizontalArrangement = Arrangement.spacedBy(10.dp)
                ) {
                    items(recommendations, key = { it.idKitab }) { book ->
                        HomeGridBookCard(
                            book = book,
                            onClick = { navController.navigate("${AppScreen.KitabDetail.route}/${book.idKitab}") }
                        )
                    }
                }
            }
        }

        item {
            SectionHeader(
                icon = Icons.AutoMirrored.Filled.TrendingUp,
                title = "Kitab Populer",
                actionLabel = "Lihat Semua",
                onActionClick = { navController.navigate(AppScreen.Katalog.route) }
            )
        }

        item {
            LazyRow(
                modifier = Modifier.fillMaxWidth(),
                contentPadding = PaddingValues(horizontal = 20.dp),
                horizontalArrangement = Arrangement.spacedBy(10.dp)
            ) {
                items(popularBooks, key = { it.idKitab }) { book ->
                    HomeGridBookCard(
                        book = book,
                        onClick = { navController.navigate("${AppScreen.KitabDetail.route}/${book.idKitab}") }
                    )
                }
            }
        }

        item {
            SectionHeader(
                icon = Icons.AutoMirrored.Filled.MenuBook,
                title = "Semua Kitab",
                actionLabel = "",
                onActionClick = {}
            )
        }

        items(listPreview, key = { it.idKitab }) { book ->
            HomeListBookCard(
                book = book,
                modifier = Modifier.padding(horizontal = 20.dp, vertical = 6.dp),
                onClick = { navController.navigate("${AppScreen.KitabDetail.route}/${book.idKitab}") }
            )
        }

        item {
            Surface(
                modifier = Modifier
                    .padding(horizontal = 20.dp, vertical = 12.dp)
                    .fillMaxWidth()
                    .clip(RoundedCornerShape(16.dp))
                    .clickable { navController.navigate(AppScreen.Katalog.route) },
                color = Color.Transparent,
                shape = RoundedCornerShape(16.dp)
            ) {
                Row(
                    modifier = Modifier
                        .fillMaxWidth()
                        .border(1.5.dp, HomeHeaderStart, RoundedCornerShape(16.dp))
                        .padding(vertical = 14.dp),
                    horizontalArrangement = Arrangement.Center,
                    verticalAlignment = Alignment.CenterVertically
                ) {
                    Text(
                        text = "Lihat Semua Kitab",
                        color = HomeHeaderStart,
                        fontSize = 14.sp,
                        fontWeight = FontWeight.Bold
                    )
                    Icon(
                        imageVector = Icons.AutoMirrored.Filled.ArrowForward,
                        contentDescription = null,
                        tint = HomeHeaderStart,
                        modifier = Modifier
                            .padding(start = 4.dp)
                            .size(16.dp)
                    )
                }
            }
        }
    }
}

@Composable
private fun HomeHeader(
    username: String,
    profilePicture: String?,
    dateText: String,
    totalBooks: Int,
    totalCategories: Int,
    totalReaders: Int,
    onOpenSearch: () -> Unit,
    onNotificationsClick: () -> Unit,
    onProfileClick: () -> Unit
) {
    Box(
        modifier = Modifier
            .fillMaxWidth()
            .background(
                Brush.linearGradient(
                    colors = listOf(HomeHeaderStart, HomeHeaderMid, HomeHeaderEnd)
                )
            )
    ) {
        Box(
            modifier = Modifier
                .align(Alignment.TopEnd)
                .size(200.dp)
                .offset(x = 32.dp, y = (-72).dp)
                .background(
                    brush = Brush.radialGradient(
                        colors = listOf(
                            Color.White.copy(alpha = 0.16f),
                            Color.White.copy(alpha = 0.04f),
                            Color.Transparent
                        )
                    ),
                    shape = CircleShape
                )
        )
        Box(
            modifier = Modifier
                .align(Alignment.BottomStart)
                .size(140.dp)
                .offset(x = (-48).dp, y = 24.dp)
                .background(
                    brush = Brush.radialGradient(
                        colors = listOf(
                            Color.Black.copy(alpha = 0.18f),
                            Color.Transparent
                        )
                    ),
                    shape = CircleShape
                )
        )

        Column(
            modifier = Modifier
                .fillMaxWidth()
                .statusBarsPadding()
                .padding(horizontal = 20.dp, vertical = 18.dp)
        ) {
        Row(
            modifier = Modifier.fillMaxWidth(),
            horizontalArrangement = Arrangement.SpaceBetween,
            verticalAlignment = Alignment.CenterVertically
        ) {
            Column {
                Text(
                    text = dateText,
                    fontSize = 12.sp,
                    color = Color.White.copy(alpha = 0.72f),
                    fontWeight = FontWeight.Medium,
                    letterSpacing = 0.3.sp
                )
                Text(
                    text = "Ahlan, ${username.substringBefore(" ")}!",
                    fontSize = 21.sp,
                    color = Color.White,
                    fontWeight = FontWeight.ExtraBold,
                    letterSpacing = (-0.3).sp,
                    modifier = Modifier.padding(top = 2.dp)
                )
                Text(
                    text = "بِسْمِ اللَّهِ — Mari mulai belajar hari ini",
                    fontSize = 12.sp,
                    color = Color.White.copy(alpha = 0.65f),
                    modifier = Modifier.padding(top = 2.dp)
                )
            }

            Row(
                horizontalArrangement = Arrangement.spacedBy(10.dp),
                verticalAlignment = Alignment.CenterVertically
            ) {
                Box(
                    modifier = Modifier
                        .size(44.dp)
                        .clip(RoundedCornerShape(16.dp))
                        .border(1.dp, Color.White.copy(alpha = 0.2f), RoundedCornerShape(16.dp))
                        .background(Color.White.copy(alpha = 0.14f))
                        .clickable(onClick = onNotificationsClick),
                    contentAlignment = Alignment.Center
                ) {
                    Icon(
                        imageVector = Icons.Default.Notifications,
                        contentDescription = "Notifikasi",
                        tint = Color.White,
                        modifier = Modifier.size(20.dp)
                    )
                }

                Box(
                    modifier = Modifier
                        .size(44.dp)
                        .clip(RoundedCornerShape(16.dp))
                        .border(1.dp, HomeGold.copy(alpha = 0.45f), RoundedCornerShape(16.dp))
                        .background(HomeGold.copy(alpha = 0.24f))
                        .clickable(onClick = onProfileClick),
                    contentAlignment = Alignment.Center
                ) {
                    val imgUrl = if (profilePicture?.startsWith("http") == true) {
                        profilePicture
                    } else if (!profilePicture.isNullOrBlank()) {
                        ApiConfig.getImageUrl("profile_pictures/$profilePicture")
                    } else {
                        null
                    }

                    if (imgUrl != null) {
                        AsyncImage(
                            model = imgUrl,
                            contentDescription = "Foto Profil",
                            modifier = Modifier.fillMaxSize(),
                            contentScale = ContentScale.Crop
                        )
                    } else {
                        Text(
                            text = username.firstOrNull()?.uppercase() ?: "U",
                            color = HomeGold,
                            fontWeight = FontWeight.ExtraBold,
                            fontSize = 18.sp
                        )
                    }
                }
            }
        }

        Row(
            modifier = Modifier
                .fillMaxWidth()
                .padding(top = 16.dp)
                .clip(RoundedCornerShape(16.dp))
                .background(Color.White.copy(alpha = 0.12f))
                .border(1.dp, Color.White.copy(alpha = 0.2f), RoundedCornerShape(16.dp))
                .clickable(onClick = onOpenSearch)
                .padding(horizontal = 14.dp, vertical = 12.dp),
            verticalAlignment = Alignment.CenterVertically
        ) {
            Icon(
                imageVector = Icons.Default.Search,
                contentDescription = null,
                tint = Color.White.copy(alpha = 0.62f),
                modifier = Modifier.size(18.dp)
            )
            Text(
                text = "Cari kitab, ulama, kategori...",
                color = Color.White.copy(alpha = 0.62f),
                fontSize = 14.sp,
                modifier = Modifier
                    .weight(1f)
                    .padding(start = 8.dp)
            )
        }

        }
    }
}

@Composable
private fun RowScope.StatCard(
    emoji: String,
    label: String,
    value: String,
    delayMillis: Int = 0
) {
    var visible by remember { mutableStateOf(false) }
    LaunchedEffect(Unit) {
        kotlinx.coroutines.delay(delayMillis.toLong())
        visible = true
    }

    androidx.compose.animation.AnimatedVisibility(
        visible = visible,
        enter = androidx.compose.animation.fadeIn(
            animationSpec = tween(durationMillis = 650, easing = FastOutSlowInEasing)
        ) + androidx.compose.animation.scaleIn(
            animationSpec = tween(durationMillis = 650, easing = FastOutSlowInEasing),
            initialScale = 0.9f
        )
    ) {
        Column(
            modifier = Modifier
                .weight(1f)
                .clip(RoundedCornerShape(14.dp))
                .border(1.dp, Color.White.copy(alpha = 0.2f), RoundedCornerShape(14.dp))
                .background(Color.White.copy(alpha = 0.1f))
                .padding(vertical = 10.dp, horizontal = 8.dp),
            horizontalAlignment = Alignment.CenterHorizontally
        ) {
            Text(text = emoji, fontSize = 18.sp)
            Text(
                text = value,
                color = HomeGold,
                fontWeight = FontWeight.ExtraBold,
                fontSize = 14.sp,
                modifier = Modifier.padding(top = 2.dp)
            )
            Text(
                text = label,
                color = Color.White.copy(alpha = 0.65f),
                fontSize = 10.sp,
                modifier = Modifier.padding(top = 2.dp)
            )
        }
    }
}

@Composable
private fun SearchResultHeader(count: Int, query: String) {
    Text(
        text = "$count kitab ditemukan untuk \"$query\"",
        fontSize = 13.sp,
        color = HomeMuted,
        modifier = Modifier.padding(horizontal = 20.dp, vertical = 16.dp)
    )
}

@Composable
private fun EmptySearchView() {
    Column(
        modifier = Modifier
            .fillMaxWidth()
            .padding(horizontal = 20.dp, vertical = 36.dp),
        horizontalAlignment = Alignment.CenterHorizontally
    ) {
        Text(text = "📖", fontSize = 44.sp)
        Text(
            text = "Kitab tidak ditemukan",
            fontSize = 15.sp,
            color = HomeSecondary,
            fontWeight = FontWeight.Bold,
            modifier = Modifier.padding(top = 8.dp)
        )
        Text(
            text = "Coba kata kunci lain",
            fontSize = 13.sp,
            color = HomeMuted,
            modifier = Modifier.padding(top = 2.dp)
        )
    }
}

@Composable
private fun FeaturedBanner(
    book: UiKitab,
    onReadNow: () -> Unit
) {
    Box(
        modifier = Modifier
            .padding(horizontal = 20.dp, vertical = 18.dp)
            .fillMaxWidth()
            .height(152.dp)
            .shadow(
                elevation = 16.dp,
                shape = RoundedCornerShape(24.dp),
                spotColor = HomeHeaderStart.copy(alpha = 0.35f),
                ambientColor = Color.Black.copy(alpha = 0.12f)
            )
            .clip(RoundedCornerShape(24.dp))
            .clickable(onClick = onReadNow)
            .background(Brush.linearGradient(colors = listOf(HomeGold, Color(0xFFA67C20))))
    ) {
        Row(modifier = Modifier.fillMaxSize()) {
            Column(
                modifier = Modifier
                    .weight(1f)
                    .padding(18.dp),
                verticalArrangement = Arrangement.Center
            ) {
                Text(
                    text = "UNGGULAN HARI INI",
                    fontSize = 10.sp,
                    color = Color.White.copy(alpha = 0.82f),
                    fontWeight = FontWeight.SemiBold
                )
                Text(
                    text = book.judul,
                    fontSize = 16.sp,
                    lineHeight = 20.sp,
                    color = Color.White,
                    fontWeight = FontWeight.ExtraBold,
                    maxLines = 2,
                    overflow = TextOverflow.Ellipsis,
                    modifier = Modifier.padding(top = 4.dp)
                )
                Text(
                    text = book.penulis,
                    fontSize = 11.sp,
                    color = Color.White.copy(alpha = 0.82f),
                    maxLines = 1,
                    overflow = TextOverflow.Ellipsis,
                    modifier = Modifier.padding(top = 2.dp)
                )
                Surface(
                    modifier = Modifier
                        .padding(top = 10.dp)
                        .clip(RoundedCornerShape(12.dp))
                        .clickable(onClick = onReadNow),
                    color = Color.White.copy(alpha = 0.18f),
                    shape = RoundedCornerShape(12.dp)
                ) {
                    Text(
                        text = "Baca Sekarang →",
                        fontSize = 12.sp,
                        color = Color.White,
                        fontWeight = FontWeight.SemiBold,
                        modifier = Modifier.padding(horizontal = 12.dp, vertical = 7.dp)
                    )
                }
            }

            Box(
                modifier = Modifier
                    .width(128.dp)
                    .fillMaxSize()
                    .background(Color.Black.copy(alpha = 0.12f)),
                contentAlignment = Alignment.Center
            ) {
                Box(
                    modifier = Modifier
                        .padding(horizontal = 14.dp, vertical = 12.dp)
                        .fillMaxHeight()
                        .aspectRatio(0.72f)
                        .clip(RoundedCornerShape(18.dp))
                        .background(
                            Brush.linearGradient(
                                colors = listOf(
                                    Color.White.copy(alpha = 0.28f),
                                    Color.White.copy(alpha = 0.12f)
                                )
                            )
                        )
                ) {
                    Text(
                        text = "📖",
                        fontSize = 34.sp,
                        modifier = Modifier.align(Alignment.Center)
                    )
                    AsyncImage(
                        model = ApiConfig.getCoverUrl(book.cover),
                        contentDescription = book.judul,
                        contentScale = ContentScale.Crop,
                        modifier = Modifier.fillMaxSize(),
                        onState = { state ->
                            if (state is coil.compose.AsyncImagePainter.State.Error) {
                                android.util.Log.e("HomeScreen", "❌ Featured Image Error: ${state.result.throwable.message}")
                            }
                        }
                    )
                }
            }
        }
    }
}

@Composable
private fun SectionHeader(
    icon: androidx.compose.ui.graphics.vector.ImageVector,
    title: String,
    actionLabel: String,
    onActionClick: () -> Unit
) {
    Row(
        modifier = Modifier
            .fillMaxWidth()
            .padding(horizontal = 20.dp, vertical = 12.dp),
        horizontalArrangement = Arrangement.SpaceBetween,
        verticalAlignment = Alignment.CenterVertically
    ) {
        Row(verticalAlignment = Alignment.CenterVertically) {
            Box(
                modifier = Modifier
                    .width(3.dp)
                    .height(20.dp)
                    .clip(RoundedCornerShape(2.dp))
                    .background(
                        Brush.verticalGradient(
                            colors = listOf(HomeHeaderStart, HomeGold)
                        )
                    )
            )
            Icon(
                imageVector = icon,
                contentDescription = null,
                tint = HomeGold,
                modifier = Modifier
                    .padding(start = 8.dp)
                    .size(18.dp)
            )
            Text(
                text = title,
                fontSize = 17.sp,
                color = HomePrimary,
                fontWeight = FontWeight.ExtraBold,
                modifier = Modifier.padding(start = 6.dp)
            )
        }

        if (actionLabel.isNotBlank()) {
            Row(
                modifier = Modifier.clickable(onClick = onActionClick),
                verticalAlignment = Alignment.CenterVertically
            ) {
                Text(
                    text = actionLabel,
                    fontSize = 13.sp,
                    color = HomeHeaderStart,
                    fontWeight = FontWeight.SemiBold
                )
                Icon(
                    imageVector = Icons.AutoMirrored.Filled.ArrowForward,
                    contentDescription = null,
                    tint = HomeHeaderStart,
                    modifier = Modifier.size(14.dp)
                )
            }
        }
    }
}

@Composable
private fun HomeGridBookCard(
    book: UiKitab,
    onClick: () -> Unit
) {
    Column(
        modifier = Modifier
            .width(146.dp)
            .clip(RoundedCornerShape(14.dp))
            .background(Color.White)
            .border(1.dp, HomeBorder, RoundedCornerShape(14.dp))
            .clickable(onClick = onClick)
            .padding(10.dp)
    ) {
        AsyncImage(
            model = ApiConfig.getCoverUrl(book.cover),
            contentDescription = book.judul,
            contentScale = ContentScale.Crop,
            modifier = Modifier
                .fillMaxWidth()
                .height(162.dp)
                .clip(RoundedCornerShape(10.dp)),
            onState = { state ->
                if (state is coil.compose.AsyncImagePainter.State.Error) {
                    android.util.Log.e("HomeScreen", "❌ Grid Image Error: ${state.result.throwable.message}")
                }
            }
        )

        Text(
            text = book.judul,
            fontSize = 13.sp,
            lineHeight = 17.sp,
            color = HomePrimary,
            fontWeight = FontWeight.Bold,
            maxLines = 2,
            overflow = TextOverflow.Ellipsis,
            modifier = Modifier.padding(top = 8.dp)
        )
        Text(
            text = book.penulis,
            fontSize = 11.sp,
            color = HomeMuted,
            maxLines = 1,
            overflow = TextOverflow.Ellipsis,
            modifier = Modifier.padding(top = 2.dp)
        )
        Text(
            text = "${formatCompact(book.views)} pembaca",
            fontSize = 10.sp,
            color = HomeHeaderStart,
            fontWeight = FontWeight.SemiBold,
            modifier = Modifier.padding(top = 6.dp)
        )
    }
}

@Composable
private fun HomeListBookCard(
    book: UiKitab,
    modifier: Modifier = Modifier,
    onClick: () -> Unit
) {
    Row(
        modifier = modifier
            .fillMaxWidth()
            .clip(RoundedCornerShape(14.dp))
            .background(Color.White)
            .border(1.dp, HomeBorder, RoundedCornerShape(14.dp))
            .clickable(onClick = onClick)
            .padding(10.dp),
        verticalAlignment = Alignment.CenterVertically
    ) {
        AsyncImage(
            model = ApiConfig.getCoverUrl(book.cover),
            contentDescription = book.judul,
            contentScale = ContentScale.Crop,
            modifier = Modifier
                .width(64.dp)
                .height(88.dp)
                .clip(RoundedCornerShape(10.dp)),
            onState = { state ->
                if (state is coil.compose.AsyncImagePainter.State.Error) {
                    android.util.Log.e("HomeScreen", "❌ List Image Error: ${state.result.throwable.message}")
                }
            }
        )

        Column(modifier = Modifier.padding(start = 10.dp).weight(1f)) {
            Text(
                text = book.judul,
                fontSize = 14.sp,
                lineHeight = 18.sp,
                color = HomePrimary,
                fontWeight = FontWeight.Bold,
                maxLines = 2,
                overflow = TextOverflow.Ellipsis
            )
            Text(
                text = book.penulis,
                fontSize = 12.sp,
                color = HomeMuted,
                maxLines = 1,
                overflow = TextOverflow.Ellipsis,
                modifier = Modifier.padding(top = 2.dp)
            )
            Text(
                text = "${book.kategori} • ${book.bahasa}",
                fontSize = 11.sp,
                color = HomeHeaderStart,
                maxLines = 1,
                overflow = TextOverflow.Ellipsis,
                modifier = Modifier.padding(top = 6.dp)
            )
        }

        Icon(
            imageVector = Icons.AutoMirrored.Filled.ArrowForward,
            contentDescription = null,
            tint = HomeMuted,
            modifier = Modifier.size(16.dp)
        )
    }
}

@Composable
private fun ErrorBanner(
    message: String,
    onRetry: () -> Unit
) {
    Column(
        modifier = Modifier
            .fillMaxWidth()
            .padding(horizontal = 20.dp, vertical = 18.dp)
            .clip(RoundedCornerShape(14.dp))
            .background(Color(0xFFFFF5F5))
            .border(1.dp, Color(0xFFFED7D7), RoundedCornerShape(14.dp))
            .padding(14.dp)
    ) {
        Text(
            text = "Tidak dapat memuat data",
            color = Color(0xFFC53030),
            fontWeight = FontWeight.Bold,
            fontSize = 13.sp
        )
        Text(
            text = message,
            color = Color(0xFF9B2C2C),
            fontSize = 12.sp,
            modifier = Modifier.padding(top = 4.dp)
        )
        HorizontalDivider(
            modifier = Modifier.padding(vertical = 10.dp),
            color = Color(0xFFFED7D7)
        )
        Row(
            modifier = Modifier
                .clip(RoundedCornerShape(10.dp))
                .background(HomeHeaderStart)
                .clickable(onClick = onRetry)
                .padding(horizontal = 14.dp, vertical = 8.dp),
            verticalAlignment = Alignment.CenterVertically
        ) {
            Icon(
                imageVector = Icons.Default.Book,
                contentDescription = null,
                tint = Color.White,
                modifier = Modifier.size(14.dp)
            )
            Text(
                text = "Coba lagi",
                color = Color.White,
                fontSize = 12.sp,
                fontWeight = FontWeight.SemiBold,
                modifier = Modifier.padding(start = 6.dp)
            )
        }
    }
}

private fun formatCompact(value: Int): String {
    return when {
        value >= 1_000_000 -> String.format(Locale.US, "%.1fM", value / 1_000_000f)
        value >= 1_000 -> String.format(Locale.US, "%.1fK", value / 1_000f)
        else -> value.toString()
    }
}

@OptIn(androidx.compose.foundation.ExperimentalFoundationApi::class)
@Composable
private fun MutiaraHikmahCard(
    quotes: List<MutiaraHikmah>,
    modifier: Modifier = Modifier
) {
    var visible by remember { mutableStateOf(false) }
    LaunchedEffect(Unit) {
        visible = true
    }

    val displayQuotes = remember(quotes) {
        if (quotes.isNotEmpty()) {
            quotes.map { it.quote to it.author }
        } else {
            listOf(
                "Barangsiapa yang menuntut ilmu untuk mendebat orang-orang bodoh, atau untuk menyombongkan diri di hadapan para ulama, atau untuk menarik perhatian manusia, maka Allah akan memasukkannya ke dalam neraka." to "Hadits Riwayat Tirmidzi",
                "Ilmu itu bukanlah dengan banyaknya meriwayatkan (hafalan), melainkan ilmu itu adalah cahaya yang Allah letakkan di dalam hati." to "Imam Malik bin Anas",
                "Bila engkau ingin tahu tingkat keimananmu, perhatikanlah caramu memperlakukan orang lain ketika engkau sedang marah." to "Imam Al-Ghazali",
                "Barangsiapa yang tidak tahan menanggung lelahnya belajar, maka ia harus menahan perihnya kebodohan." to "Imam Asy-Syafii",
                "Janganlah engkau menuntut ilmu melainkan karena tiga hal: untuk mendekatkan diri kepada Allah, menghilangkan kebodohan dari dirimu, dan mengamalkannya." to "Imam Sufyan Ats-Tsauri",
                "Obat hati itu ada lima perkara: membaca Al-Qur'an dengan tadabur, mengosongkan perut (berpuasa), mendirikan shalat malam (tahajjud), merendahkan diri di hadapan Allah di sepertiga malam, dan bermajelis dengan orang-orang shalih." to "Imam Ibrahim Al-Khawwas",
                "Bila hati dipenuhi dengan kecintaan kepada dunia, maka nasehat tidak akan mempan baginya, laksana air yang mengalir di atas batu licin." to "Syaikh Fudhail bin Iyadh"
            )
        }
    }

    val context = LocalContext.current
    val pagerState = androidx.compose.foundation.pager.rememberPagerState(pageCount = { displayQuotes.size })

    // Auto-scroll pager every 5 seconds
    LaunchedEffect(displayQuotes) {
        if (displayQuotes.size > 1) {
            while (true) {
                kotlinx.coroutines.delay(5000)
                val nextPage = (pagerState.currentPage + 1) % displayQuotes.size
                pagerState.animateScrollToPage(nextPage)
            }
        }
    }

    androidx.compose.animation.AnimatedVisibility(
        visible = visible,
        enter = androidx.compose.animation.fadeIn(
            animationSpec = tween(durationMillis = 800, easing = FastOutSlowInEasing)
        ) + androidx.compose.animation.slideInVertically(
            animationSpec = tween(durationMillis = 800, easing = FastOutSlowInEasing),
            initialOffsetY = { it / 3 }
        )
    ) {
        Card(
            modifier = modifier
                .fillMaxWidth()
                .padding(horizontal = 20.dp, vertical = 8.dp),
            shape = RoundedCornerShape(20.dp),
            colors = CardDefaults.cardColors(containerColor = Color.White),
            elevation = CardDefaults.cardElevation(defaultElevation = 2.dp)
        ) {
            Column(
                modifier = Modifier.padding(18.dp)
            ) {
                Row(
                    verticalAlignment = Alignment.CenterVertically
                ) {
                    Icon(
                        imageVector = Icons.Default.Star,
                        contentDescription = null,
                        tint = HomeGold,
                        modifier = Modifier.size(16.dp)
                    )
                    Spacer(modifier = Modifier.width(6.dp))
                    Text(
                        text = "MUTIARA HIKMAH",
                        fontSize = 11.sp,
                        fontWeight = FontWeight.Bold,
                        color = HomeHeaderStart,
                        letterSpacing = 0.8.sp
                    )
                }
                
                Spacer(modifier = Modifier.height(10.dp))
                
                // Horizontal sliding quotes
                androidx.compose.foundation.pager.HorizontalPager(
                    state = pagerState,
                    modifier = Modifier.fillMaxWidth()
                ) { page ->
                    val quote = displayQuotes[page]
                    Column(
                        modifier = Modifier.fillMaxWidth()
                    ) {
                        Text(
                            text = "“${quote.first}”",
                            fontSize = 13.sp,
                            fontWeight = FontWeight.Medium,
                            color = HomePrimary,
                            lineHeight = 18.sp,
                            style = androidx.compose.ui.text.TextStyle(fontStyle = androidx.compose.ui.text.font.FontStyle.Italic),
                            modifier = Modifier.heightIn(min = 54.dp)
                        )
                        Spacer(modifier = Modifier.height(6.dp))
                        Text(
                            text = quote.second,
                            fontSize = 11.sp,
                            fontWeight = FontWeight.Bold,
                            color = HomeSecondary,
                            maxLines = 1,
                            overflow = TextOverflow.Ellipsis
                        )
                    }
                }
                
                Spacer(modifier = Modifier.height(12.dp))
                
                Row(
                    modifier = Modifier.fillMaxWidth(),
                    horizontalArrangement = Arrangement.SpaceBetween,
                    verticalAlignment = Alignment.CenterVertically
                ) {
                    // Indicator Dots
                    Row(
                        horizontalArrangement = Arrangement.spacedBy(6.dp),
                        verticalAlignment = Alignment.CenterVertically
                    ) {
                        repeat(displayQuotes.size) { index ->
                            val active = pagerState.currentPage == index
                            val width = if (active) 16.dp else 6.dp
                            val color = if (active) HomeHeaderStart else HomeHeaderStart.copy(alpha = 0.2f)
                            Box(
                                modifier = Modifier
                                    .size(width = width, height = 6.dp)
                                    .clip(CircleShape)
                                    .background(color)
                            )
                        }
                    }
                    
                    Surface(
                        onClick = {
                            val activeQuote = displayQuotes[pagerState.currentPage]
                            val clipboard = context.getSystemService(android.content.Context.CLIPBOARD_SERVICE) as android.content.ClipboardManager
                            val clip = android.content.ClipData.newPlainText("Mutiara Hikmah", "“${activeQuote.first}” — ${activeQuote.second}")
                            clipboard.setPrimaryClip(clip)
                            android.widget.Toast.makeText(context, "Nasehat disalin ke papan klip!", android.widget.Toast.LENGTH_SHORT).show()
                        },
                        color = HomeHeaderStart.copy(alpha = 0.08f),
                        shape = RoundedCornerShape(8.dp)
                    ) {
                        Row(
                            modifier = Modifier.padding(horizontal = 10.dp, vertical = 6.dp),
                            verticalAlignment = Alignment.CenterVertically
                        ) {
                            Icon(
                                imageVector = Icons.Default.Star,
                                contentDescription = "Salin",
                                tint = HomeHeaderStart,
                                modifier = Modifier.size(12.dp)
                            )
                            Spacer(modifier = Modifier.width(4.dp))
                            Text(
                                text = "Salin",
                                fontSize = 10.5.sp,
                                fontWeight = FontWeight.Bold,
                                color = HomeHeaderStart
                            )
                        }
                    }
                }
            }
        }
    }
}

@Composable
private fun LanjutkanMembacaCard(
    historyItem: com.example.al_kutub.model.HistoryItemData,
    onClick: () -> Unit,
    modifier: Modifier = Modifier
) {
    val kitab = historyItem.kitab ?: return
    val currentPage = historyItem.current_page
    val totalPages = historyItem.total_pages
    val percentage = if (totalPages > 0) {
        (currentPage.toFloat() / totalPages.toFloat()).coerceIn(0f, 1f)
    } else {
        0f
    }
    val percentageText = (percentage * 100).toInt()

    Card(
        modifier = modifier
            .fillMaxWidth()
            .padding(horizontal = 20.dp, vertical = 8.dp)
            .clickable(onClick = onClick),
        shape = RoundedCornerShape(24.dp),
        colors = CardDefaults.cardColors(containerColor = Color.Transparent),
        elevation = CardDefaults.cardElevation(defaultElevation = 0.dp)
    ) {
        Box(
            modifier = Modifier
                .fillMaxWidth()
                .background(
                    brush = Brush.linearGradient(
                        colors = listOf(
                            Color(0xFF1B5E3B),
                            Color(0xFF2D7A52),
                            Color(0xFF1A4A30)
                        )
                    )
                )
                .padding(20.dp)
        ) {
            // Background gold decorative circle
            Box(
                modifier = Modifier
                    .size(150.dp)
                    .align(Alignment.BottomEnd)
                    .offset(x = 50.dp, y = 50.dp)
                    .background(
                        color = Color(0xFFC8A951).copy(alpha = 0.1f),
                        shape = CircleShape
                    )
            )

            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween,
                verticalAlignment = Alignment.CenterVertically
            ) {
                Column(
                    modifier = Modifier.weight(1f)
                ) {
                    // Badge and Time Ago
                    Row(
                        verticalAlignment = Alignment.CenterVertically,
                        horizontalArrangement = Arrangement.spacedBy(8.dp)
                    ) {
                        Surface(
                            color = Color(0xFFC8A951).copy(alpha = 0.2f),
                            shape = RoundedCornerShape(12.dp),
                            border = androidx.compose.foundation.BorderStroke(
                                1.dp,
                                Color(0xFFC8A951).copy(alpha = 0.4f)
                            )
                        ) {
                            Row(
                                modifier = Modifier.padding(horizontal = 10.dp, vertical = 4.dp),
                                verticalAlignment = Alignment.CenterVertically,
                                horizontalArrangement = Arrangement.spacedBy(4.dp)
                            ) {
                                Icon(
                                    imageVector = Icons.Default.PlayArrow,
                                    contentDescription = null,
                                    tint = Color(0xFFC8A951),
                                    modifier = Modifier.size(12.dp)
                                )
                                Text(
                                    text = "Lanjutkan Membaca",
                                    color = Color(0xFFC8A951),
                                    fontSize = 9.sp,
                                    fontWeight = FontWeight.Bold,
                                    letterSpacing = 0.5.sp
                                )
                            }
                        }
                        
                        if (historyItem.time_ago.isNotBlank()) {
                            Text(
                                text = historyItem.time_ago,
                                color = Color.White.copy(alpha = 0.7f),
                                fontSize = 11.sp,
                                fontWeight = FontWeight.Medium
                            )
                        }
                    }

                    Spacer(modifier = Modifier.height(10.dp))

                    // Title
                    Text(
                        text = kitab.judul ?: "",
                        color = Color.White,
                        fontSize = 18.sp,
                        fontWeight = FontWeight.ExtraBold,
                        maxLines = 2,
                        overflow = TextOverflow.Ellipsis,
                        lineHeight = 22.sp
                    )

                    Spacer(modifier = Modifier.height(4.dp))

                    // Penulis
                    Row(
                        verticalAlignment = Alignment.CenterVertically,
                        horizontalArrangement = Arrangement.spacedBy(4.dp)
                    ) {
                        Icon(
                            imageVector = Icons.Default.Edit,
                            contentDescription = null,
                            tint = Color(0xFFC8A951),
                            modifier = Modifier.size(12.dp)
                        )
                        Text(
                            text = kitab.penulis ?: "",
                            color = Color.White.copy(alpha = 0.9f),
                            fontSize = 12.sp,
                            fontWeight = FontWeight.Medium,
                            maxLines = 1,
                            overflow = TextOverflow.Ellipsis
                        )
                    }

                    Spacer(modifier = Modifier.height(18.dp))

                    // Progress section
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.SpaceBetween,
                        verticalAlignment = Alignment.CenterVertically
                    ) {
                        Text(
                            text = "Progres Membaca",
                            color = Color.White.copy(alpha = 0.9f),
                            fontSize = 12.sp,
                            fontWeight = FontWeight.SemiBold
                        )
                        Text(
                            text = "$percentageText% Selesai",
                            color = Color(0xFFC8A951),
                            fontSize = 12.sp,
                            fontWeight = FontWeight.Bold
                        )
                    }

                    Spacer(modifier = Modifier.height(6.dp))

                    // Linear progress indicator
                    LinearProgressIndicator(
                        progress = { percentage },
                        modifier = Modifier
                            .fillMaxWidth()
                            .height(6.dp)
                            .clip(RoundedCornerShape(3.dp)),
                        color = Color(0xFFC8A951),
                        trackColor = Color.White.copy(alpha = 0.2f)
                    )

                    Spacer(modifier = Modifier.height(4.dp))

                    Text(
                        text = "Terakhir di Halaman $currentPage dari ${if (totalPages > 0) totalPages else "?"}",
                        color = Color.White.copy(alpha = 0.7f),
                        fontSize = 11.sp,
                        fontWeight = FontWeight.Medium
                    )
                }

                Spacer(modifier = Modifier.width(16.dp))

                // Floating Cover image
                Card(
                    shape = RoundedCornerShape(12.dp),
                    elevation = CardDefaults.cardElevation(defaultElevation = 8.dp),
                    modifier = Modifier
                        .width(75.dp)
                        .height(110.dp)
                ) {
                    val coverUrl = kitab.cover?.let {
                        if (it.startsWith("http")) it else "http://ameekiw19.web.id/cover/$it"
                    } ?: ""

                    Box(
                        modifier = Modifier.fillMaxSize()
                    ) {
                        if (coverUrl.isNotBlank()) {
                            AsyncImage(
                                model = coverUrl,
                                contentDescription = kitab.judul,
                                contentScale = ContentScale.Crop,
                                modifier = Modifier.fillMaxSize()
                            )
                        } else {
                            Box(
                                modifier = Modifier
                                    .fillMaxSize()
                                    .background(
                                        Brush.linearGradient(
                                            colors = listOf(Color(0xFFC8A951), Color(0xFFB09240))
                                        )
                                    ),
                                contentAlignment = Alignment.Center
                            ) {
                                Icon(
                                    imageVector = Icons.Default.Book,
                                    contentDescription = null,
                                    tint = Color.White,
                                    modifier = Modifier.size(24.dp)
                                )
                            }
                        }
                    }
                }
            }
        }
    }
}

