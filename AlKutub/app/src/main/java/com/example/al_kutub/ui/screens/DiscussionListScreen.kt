package com.example.al_kutub.ui.screens

import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.ArrowBack
import androidx.compose.material.icons.filled.Add
import androidx.compose.material.icons.filled.ChatBubbleOutline
import androidx.compose.material.icons.filled.Group
import androidx.compose.material.icons.filled.PinDrop
import androidx.compose.material.icons.filled.PushPin
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.clip
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.style.TextOverflow
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.hilt.navigation.compose.hiltViewModel
import coil.compose.AsyncImage
import com.example.al_kutub.api.ApiConfig
import com.example.al_kutub.model.Discussion
import com.example.al_kutub.ui.viewmodel.DiscussionUiState
import com.example.al_kutub.ui.viewmodel.DiscussionViewModel

private val ListBackground = Color(0xFFFAFAF5)
private val ListPrimary = Color(0xFF1A2E1A)
private val ListGreen = Color(0xFF1B5E3B)
private val ListGold = Color(0xFFC8A951)
private val ListMuted = Color(0xFF8B8070)

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun DiscussionListScreen(
    kitabId: Int,
    kitabTitle: String,
    onBack: () -> Unit,
    onNavigateToDetail: (Int) -> Unit,
    onNavigateToCreate: () -> Unit,
    viewModel: DiscussionViewModel = hiltViewModel()
) {
    val uiState by viewModel.uiState.collectAsState()
    val toastMessage by viewModel.toastMessage.collectAsState()

    LaunchedEffect(kitabId) {
        viewModel.loadDiscussions(kitabId)
    }

    LaunchedEffect(toastMessage) {
        toastMessage?.let {
            // Handle toast if needed, or use snackbar
            viewModel.clearToast()
        }
    }

    Scaffold(
        topBar = {
            TopAppBar(
                title = {
                    Column {
                        Text(
                            "Halaqah Diskusi",
                            fontSize = 18.sp,
                            fontWeight = FontWeight.Bold,
                            color = ListPrimary
                        )
                        Text(
                            kitabTitle,
                            fontSize = 12.sp,
                            color = ListMuted,
                            maxLines = 1,
                            overflow = TextOverflow.Ellipsis
                        )
                    }
                },
                navigationIcon = {
                    IconButton(onClick = onBack) {
                        Icon(Icons.AutoMirrored.Filled.ArrowBack, contentDescription = "Kembali", tint = ListPrimary)
                    }
                },
                colors = TopAppBarDefaults.topAppBarColors(containerColor = ListBackground)
            )
        },
        floatingActionButton = {
            FloatingActionButton(
                onClick = onNavigateToCreate,
                containerColor = ListGreen,
                contentColor = Color.White,
                shape = CircleShape
            ) {
                Icon(Icons.Default.Add, contentDescription = "Buat Topik")
            }
        },
        containerColor = ListBackground
    ) { paddingValues ->
        Box(modifier = Modifier.padding(paddingValues).fillMaxSize()) {
            when (val state = uiState) {
                is DiscussionUiState.Loading -> {
                    CircularProgressIndicator(modifier = Modifier.align(Alignment.Center), color = ListGreen)
                }
                is DiscussionUiState.Success -> {
                    if (state.discussions.isEmpty()) {
                        EmptyDiscussionState()
                    } else {
                        LazyColumn(
                            modifier = Modifier.fillMaxSize(),
                            contentPadding = PaddingValues(16.dp),
                            verticalArrangement = Arrangement.spacedBy(12.dp)
                        ) {
                            items(state.discussions) { discussion ->
                                DiscussionItem(
                                    discussion = discussion,
                                    onClick = { onNavigateToDetail(discussion.id) }
                                )
                            }
                        }
                    }
                }
                is DiscussionUiState.Error -> {
                    Text(
                        state.message,
                        modifier = Modifier.align(Alignment.Center),
                        color = Color.Red
                    )
                }
                else -> {}
            }
        }
    }
}

@Composable
fun DiscussionItem(discussion: Discussion, onClick: () -> Unit) {
    Card(
        modifier = Modifier.fillMaxWidth().clickable(onClick = onClick),
        shape = RoundedCornerShape(16.dp),
        colors = CardDefaults.cardColors(containerColor = Color.White),
        elevation = CardDefaults.cardElevation(defaultElevation = 2.dp)
    ) {
        Column(modifier = Modifier.padding(16.dp)) {
            Row(verticalAlignment = Alignment.CenterVertically) {
                if (discussion.isPinned) {
                    Icon(
                        Icons.Default.PushPin,
                        contentDescription = "Pinned",
                        tint = ListGold,
                        modifier = Modifier.size(16.dp).padding(end = 4.dp)
                    )
                }
                Text(
                    text = discussion.title,
                    fontSize = 16.sp,
                    fontWeight = FontWeight.Bold,
                    color = ListPrimary,
                    maxLines = 2,
                    overflow = TextOverflow.Ellipsis,
                    modifier = Modifier.weight(1f)
                )
            }
            
            Spacer(modifier = Modifier.height(8.dp))
            
            Text(
                text = discussion.content,
                fontSize = 13.sp,
                color = ListMuted,
                maxLines = 2,
                overflow = TextOverflow.Ellipsis
            )
            
            Spacer(modifier = Modifier.height(12.dp))
            
            Row(
                verticalAlignment = Alignment.CenterVertically,
                horizontalArrangement = Arrangement.SpaceBetween,
                modifier = Modifier.fillMaxWidth()
            ) {
                Row(verticalAlignment = Alignment.CenterVertically) {
                    Box(
                        modifier = Modifier
                            .size(24.dp)
                            .clip(CircleShape)
                            .background(ListGreen.copy(alpha = 0.1f)),
                        contentAlignment = Alignment.Center
                    ) {
                        val pic = discussion.user?.profilePicture
                        if (!pic.isNullOrBlank()) {
                            val imgUrl = if (pic.startsWith("http")) pic else ApiConfig.getImageUrl("profile_pictures/$pic")
                            AsyncImage(
                                model = imgUrl,
                                contentDescription = null,
                                modifier = Modifier.fillMaxSize(),
                                contentScale = androidx.compose.ui.layout.ContentScale.Crop
                            )
                        } else {
                            Text(
                                text = (discussion.user?.username ?: "U").take(1).uppercase(),
                                fontSize = 10.sp,
                                fontWeight = FontWeight.Bold,
                                color = ListGreen
                            )
                        }
                    }
                    Spacer(modifier = Modifier.width(8.dp))
                    Text(
                        text = discussion.user?.username ?: "User",
                        fontSize = 12.sp,
                        color = ListPrimary,
                        fontWeight = FontWeight.Medium
                    )
                }
                
                Row(verticalAlignment = Alignment.CenterVertically) {
                    Icon(
                        Icons.Default.ChatBubbleOutline,
                        contentDescription = null,
                        tint = ListMuted,
                        modifier = Modifier.size(14.dp)
                    )
                    Spacer(modifier = Modifier.width(4.dp))
                    Text(
                        text = "${discussion.repliesCount}",
                        fontSize = 11.sp,
                        color = ListMuted
                    )
                    Spacer(modifier = Modifier.width(10.dp))
                    Icon(
                        Icons.Default.Group,
                        contentDescription = null,
                        tint = ListMuted,
                        modifier = Modifier.size(14.dp)
                    )
                    Spacer(modifier = Modifier.width(4.dp))
                    Text(
                        text = "${discussion.participantsCount}",
                        fontSize = 11.sp,
                        color = ListMuted
                    )
                }
            }
        }
    }
}

@Composable
fun EmptyDiscussionState() {
    Column(
        modifier = Modifier.fillMaxSize().padding(32.dp),
        horizontalAlignment = Alignment.CenterHorizontally,
        verticalArrangement = Arrangement.Center
    ) {
        Icon(
            Icons.Default.ChatBubbleOutline,
            contentDescription = null,
            tint = ListMuted.copy(alpha = 0.3f),
            modifier = Modifier.size(80.dp)
        )
        Spacer(modifier = Modifier.height(16.dp))
        Text(
            "Belum ada diskusi",
            fontSize = 18.sp,
            fontWeight = FontWeight.Bold,
            color = ListPrimary
        )
        Spacer(modifier = Modifier.height(8.dp))
        Text(
            "Jadilah yang pertama memulai pembahasan tentang kitab ini.",
            fontSize = 14.sp,
            color = ListMuted,
            textAlign = androidx.compose.ui.text.style.TextAlign.Center
        )
    }
}
