package com.example.al_kutub.ui.screens

import androidx.compose.foundation.background
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.foundation.verticalScroll
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.ArrowBack
import androidx.compose.material.icons.filled.Book
import androidx.compose.material.icons.filled.Bookmark
import androidx.compose.material.icons.filled.MenuBook
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.clip
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontStyle
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.hilt.navigation.compose.hiltViewModel
import coil.compose.AsyncImage
import com.example.al_kutub.api.ApiConfig
import com.example.al_kutub.ui.viewmodel.ArticleDetailUiState
import com.example.al_kutub.ui.viewmodel.ArticleViewModel

private val ScreenBackground = Color(0xFFFAFAF5)
private val PrimaryGreen = Color(0xFF1B5E3B)
private val TextDark = Color(0xFF1A2E1A)
private val AccentGold = Color(0xFFC8A951)
private val TextMuted = Color(0xFF8B8070)

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun ArticleDetailScreen(
    articleSlug: String,
    onBack: () -> Unit,
    onNavigateToPdf: (Int, String) -> Unit,
    viewModel: ArticleViewModel = hiltViewModel()
) {
    val detailUiState by viewModel.detailUiState.collectAsState()

    LaunchedEffect(articleSlug) {
        viewModel.loadArticleDetail(articleSlug)
    }

    Scaffold(
        topBar = {
            TopAppBar(
                title = { Text("Detail Kajian", fontSize = 18.sp, fontWeight = FontWeight.Bold, color = TextDark) },
                navigationIcon = {
                    IconButton(onClick = onBack) {
                        Icon(
                            imageVector = Icons.AutoMirrored.Filled.ArrowBack,
                            contentDescription = "Kembali",
                            tint = TextDark
                        )
                    }
                },
                colors = TopAppBarDefaults.topAppBarColors(containerColor = ScreenBackground)
            )
        },
        containerColor = ScreenBackground
    ) { paddingValues ->
        Box(
            modifier = Modifier
                .padding(paddingValues)
                .fillMaxSize()
        ) {
            when (val state = detailUiState) {
                is ArticleDetailUiState.Loading -> {
                    CircularProgressIndicator(
                        modifier = Modifier.align(Alignment.Center),
                        color = PrimaryGreen
                    )
                }
                is ArticleDetailUiState.Success -> {
                    val article = state.article
                    val scrollState = rememberScrollState()

                    // Convert HTML to plain text cleanly for Compose UI
                    val cleanText = remember(article.content) {
                        android.text.Html.fromHtml(
                            article.content,
                            android.text.Html.FROM_HTML_MODE_LEGACY
                        ).toString().trim()
                    }

                    Column(
                        modifier = Modifier
                            .fillMaxSize()
                            .verticalScroll(scrollState)
                            .padding(16.dp)
                    ) {
                        // Category Badge
                        Text(
                            text = article.kategori.uppercase(),
                            color = PrimaryGreen,
                            fontSize = 11.sp,
                            fontWeight = FontWeight.Bold,
                            modifier = Modifier
                                .background(PrimaryGreen.copy(alpha = 0.08f), RoundedCornerShape(6.dp))
                                .padding(horizontal = 8.dp, vertical = 4.dp)
                        )

                        Spacer(modifier = Modifier.height(10.dp))

                        // Title
                        Text(
                            text = article.title,
                            fontSize = 22.sp,
                            fontWeight = FontWeight.ExtraBold,
                            color = TextDark,
                            lineHeight = 28.sp
                        )

                        Spacer(modifier = Modifier.height(8.dp))

                        // Date and Views Meta
                        Text(
                            text = "Diterbitkan pada ${article.createdAt.take(10)} • Dibaca ${article.views} kali",
                            fontSize = 12.sp,
                            color = TextMuted
                        )

                        Spacer(modifier = Modifier.height(16.dp))

                        Divider(color = Color(0xFFE2E8F0))

                        Spacer(modifier = Modifier.height(16.dp))

                        // Referenced Kitab Card
                        if (article.kitab != null) {
                            Card(
                                modifier = Modifier
                                    .fillMaxWidth()
                                    .padding(vertical = 8.dp),
                                shape = RoundedCornerShape(12.dp),
                                colors = CardDefaults.cardColors(containerColor = Color(0xFFF1F5F9))
                            ) {
                                Column(modifier = Modifier.padding(16.dp)) {
                                    Row(verticalAlignment = Alignment.CenterVertically) {
                                        Icon(
                                            imageVector = Icons.Default.Book,
                                            contentDescription = null,
                                            tint = PrimaryGreen,
                                            modifier = Modifier.size(20.dp)
                                        )
                                        Spacer(modifier = Modifier.width(8.dp))
                                        Text(
                                            text = "Rujukan Kitab Asli",
                                            fontSize = 14.sp,
                                            fontWeight = FontWeight.Bold,
                                            color = TextDark
                                        )
                                    }

                                    Spacer(modifier = Modifier.height(8.dp))

                                    Text(
                                        text = article.kitab.judul,
                                        fontSize = 14.sp,
                                        fontWeight = FontWeight.Bold,
                                        color = PrimaryGreen
                                    )
                                    Text(
                                        text = "Karya: ${article.kitab.penulis}",
                                        fontSize = 12.sp,
                                        color = TextMuted
                                    )

                                    if (article.referensiHalaman != null) {
                                        Spacer(modifier = Modifier.height(6.dp))
                                        Text(
                                            text = "Pembahasan di Halaman: ${article.referensiHalaman}",
                                            fontSize = 12.sp,
                                            fontWeight = FontWeight.SemiBold,
                                            color = AccentGold
                                        )
                                    }

                                    Spacer(modifier = Modifier.height(12.dp))

                                    Button(
                                        onClick = {
                                            onNavigateToPdf(
                                                article.kitab.idKitab,
                                                "${article.kitab.filePdf}|${article.referensiHalaman ?: 1}"
                                            )
                                        },
                                        modifier = Modifier.fillMaxWidth(),
                                        colors = ButtonDefaults.buttonColors(containerColor = PrimaryGreen),
                                        shape = RoundedCornerShape(8.dp)
                                    ) {
                                        Icon(
                                            imageVector = Icons.Default.MenuBook,
                                            contentDescription = null,
                                            modifier = Modifier.size(16.dp)
                                        )
                                        Spacer(modifier = Modifier.width(8.dp))
                                        Text("Buka Kitab Rujukan PDF", fontSize = 13.sp, fontWeight = FontWeight.Bold)
                                    }
                                }
                            }
                        }

                        Spacer(modifier = Modifier.height(16.dp))

                        // Article Body Content
                        Text(
                            text = cleanText,
                            fontSize = 15.sp,
                            color = TextDark,
                            lineHeight = 24.sp
                        )

                        Spacer(modifier = Modifier.height(24.dp))

                        Divider(color = Color(0xFFE2E8F0))

                        Spacer(modifier = Modifier.height(16.dp))

                        // Author Profile Card (Academic Credential Info)
                        Card(
                            modifier = Modifier
                                .fillMaxWidth()
                                .padding(vertical = 8.dp),
                            shape = RoundedCornerShape(16.dp),
                            colors = CardDefaults.cardColors(containerColor = Color.White),
                            elevation = CardDefaults.cardElevation(defaultElevation = 1.dp)
                        ) {
                            Column(modifier = Modifier.padding(16.dp)) {
                                Row(verticalAlignment = Alignment.CenterVertically) {
                                    Box(
                                        modifier = Modifier
                                            .size(48.dp)
                                            .clip(CircleShape)
                                            .background(PrimaryGreen.copy(alpha = 0.1f)),
                                        contentAlignment = Alignment.Center
                                    ) {
                                    if (article.customAuthor != null) {
                                        Text(
                                            text = article.customAuthor.take(1).uppercase(),
                                            fontSize = 18.sp,
                                            fontWeight = FontWeight.Bold,
                                            color = PrimaryGreen
                                        )
                                    } else if (article.author?.profilePicture != null) {
                                        val pic = article.author.profilePicture
                                        val imgUrl = if (pic.startsWith("http")) pic else ApiConfig.getImageUrl("profile_pictures/$pic")
                                        AsyncImage(
                                            model = imgUrl,
                                            contentDescription = null,
                                            modifier = Modifier.fillMaxSize(),
                                            contentScale = androidx.compose.ui.layout.ContentScale.Crop
                                        )
                                    } else {
                                        Text(
                                            text = (article.author?.username ?: "A").take(1).uppercase(),
                                            fontSize = 18.sp,
                                            fontWeight = FontWeight.Bold,
                                            color = PrimaryGreen
                                        )
                                    }
                                }
                                Spacer(modifier = Modifier.width(12.dp))
                                Column {
                                    Text(
                                        text = article.customAuthor ?: article.author?.username ?: "Kontributor Al-Kutub",
                                        fontSize = 15.sp,
                                        fontWeight = FontWeight.Bold,
                                        color = TextDark
                                    )
                                    if (article.customAuthor != null) {
                                        Text(
                                            text = "Penulis Rujukan",
                                            fontSize = 12.sp,
                                            color = AccentGold,
                                            fontWeight = FontWeight.SemiBold
                                        )
                                    } else if (article.author?.pendidikanTerakhir != null) {
                                        Text(
                                            text = article.author.pendidikanTerakhir,
                                            fontSize = 12.sp,
                                            color = AccentGold,
                                            fontWeight = FontWeight.SemiBold
                                        )
                                    }
                                }
                            }

                            val bioText = if (article.customAuthor != null) {
                                "Risalah kajian ilmiah dakwah bersumber dari kitab ulama terpercaya."
                            } else {
                                article.author?.biografiSingkat
                            }

                            if (bioText != null) {
                                Spacer(modifier = Modifier.height(12.dp))
                                Text(
                                    text = bioText,
                                    fontSize = 13.sp,
                                    color = TextMuted,
                                    lineHeight = 18.sp,
                                    fontStyle = FontStyle.Italic
                                )
                            }
                            }
                        }

                        Spacer(modifier = Modifier.height(32.dp))
                    }
                }
                is ArticleDetailUiState.Error -> {
                    Text(
                        text = state.message,
                        color = Color.Red,
                        modifier = Modifier
                            .align(Alignment.Center)
                            .padding(16.dp)
                    )
                }
            }
        }
    }
}
