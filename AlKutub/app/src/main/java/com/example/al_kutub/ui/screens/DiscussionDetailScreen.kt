package com.example.al_kutub.ui.screens

import androidx.compose.foundation.background
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.ArrowBack
import androidx.compose.material.icons.automirrored.filled.Send
import androidx.compose.material.icons.filled.Group
import androidx.compose.material.icons.filled.PushPin
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.clip
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.hilt.navigation.compose.hiltViewModel
import com.example.al_kutub.model.Discussion
import com.example.al_kutub.model.DiscussionReply
import com.example.al_kutub.ui.viewmodel.DiscussionDetailUiState
import com.example.al_kutub.ui.viewmodel.DiscussionViewModel
import coil.compose.AsyncImage
import com.example.al_kutub.api.ApiConfig

private val DetailBackground = Color(0xFFFAFAF5)
private val DetailPrimary = Color(0xFF1A2E1A)
private val DetailGreen = Color(0xFF1B5E3B)
private val DetailGold = Color(0xFFC8A951)
private val DetailMuted = Color(0xFF8B8070)

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun DiscussionDetailScreen(
    discussionId: Int,
    onBack: () -> Unit,
    viewModel: DiscussionViewModel = hiltViewModel()
) {
    val detailUiState by viewModel.detailUiState.collectAsState()
    val isSubmitting by viewModel.isSubmitting.collectAsState()
    var replyText by remember { mutableStateOf("") }

    LaunchedEffect(discussionId) {
        viewModel.loadDiscussionDetail(discussionId)
    }

    Scaffold(
        topBar = {
            TopAppBar(
                title = { Text("Detail Diskusi", fontSize = 18.sp, fontWeight = FontWeight.Bold) },
                navigationIcon = {
                    IconButton(onClick = onBack) {
                        Icon(Icons.AutoMirrored.Filled.ArrowBack, contentDescription = "Kembali")
                    }
                },
                colors = TopAppBarDefaults.topAppBarColors(containerColor = DetailBackground)
            )
        },
        bottomBar = {
            ReplyInputField(
                text = replyText,
                onTextChange = { replyText = it },
                onSend = {
                    viewModel.postReply(discussionId, replyText) {
                        replyText = ""
                    }
                },
                isSubmitting = isSubmitting
            )
        },
        containerColor = DetailBackground
    ) { paddingValues ->
        Box(modifier = Modifier.padding(paddingValues).fillMaxSize()) {
            when (val state = detailUiState) {
                is DiscussionDetailUiState.Loading -> {
                    CircularProgressIndicator(modifier = Modifier.align(Alignment.Center), color = DetailGreen)
                }
                is DiscussionDetailUiState.Success -> {
                    LazyColumn(
                        modifier = Modifier.fillMaxSize(),
                        contentPadding = PaddingValues(16.dp)
                    ) {
                        item {
                            DiscussionHeader(state.discussion)
                        }
                        
                        item {
                            Spacer(modifier = Modifier.height(24.dp))
                            Text(
                                "Balasan (${state.replies.size})",
                                fontSize = 14.sp,
                                fontWeight = FontWeight.Bold,
                                color = DetailPrimary
                            )
                            Spacer(modifier = Modifier.height(12.dp))
                        }
                        
                        items(state.replies) { reply ->
                            ReplyItem(reply)
                            Spacer(modifier = Modifier.height(12.dp))
                        }
                        
                        item {
                            Spacer(modifier = Modifier.height(80.dp)) // Extra space for bottom bar
                        }
                    }
                }
                is DiscussionDetailUiState.Error -> {
                    Text(state.message, modifier = Modifier.align(Alignment.Center), color = Color.Red)
                }
            }
        }
    }
}

@Composable
fun DiscussionHeader(discussion: Discussion) {
    Column {
        Row(verticalAlignment = Alignment.CenterVertically) {
            Box(
                modifier = Modifier
                    .size(40.dp)
                    .clip(CircleShape)
                    .background(DetailGreen.copy(alpha = 0.1f)),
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
                        fontSize = 16.sp,
                        fontWeight = FontWeight.Bold,
                        color = DetailGreen
                    )
                }
            }
            Spacer(modifier = Modifier.width(12.dp))
            Column {
                Text(discussion.user?.username ?: "User", fontWeight = FontWeight.Bold, color = DetailPrimary)
                Text(discussion.createdAt, fontSize = 12.sp, color = DetailMuted)
            }
            
            if (discussion.isPinned) {
                Spacer(modifier = Modifier.weight(1f))
                Icon(Icons.Default.PushPin, contentDescription = null, tint = DetailGold, modifier = Modifier.size(18.dp))
            }
        }
        
        Spacer(modifier = Modifier.height(16.dp))
        
        Text(discussion.title, fontSize = 20.sp, fontWeight = FontWeight.ExtraBold, color = DetailPrimary)
        Spacer(modifier = Modifier.height(8.dp))
        Text(discussion.content, fontSize = 15.sp, lineHeight = 22.sp, color = DetailPrimary.copy(alpha = 0.8f))
        
        Spacer(modifier = Modifier.height(16.dp))
        Row(verticalAlignment = Alignment.CenterVertically) {
            Icon(
                Icons.Default.Group,
                contentDescription = null,
                tint = DetailGreen,
                modifier = Modifier.size(16.dp)
            )
            Spacer(modifier = Modifier.width(6.dp))
            Text(
                text = "${discussion.participantsCount} Peserta dalam Halaqah ini",
                fontSize = 12.sp,
                fontWeight = FontWeight.Bold,
                color = DetailGreen
            )
        }
        Spacer(modifier = Modifier.height(16.dp))
        HorizontalDivider(color = DetailPrimary.copy(alpha = 0.05f))
    }
}

@Composable
fun ReplyItem(reply: DiscussionReply) {
    Card(
        modifier = Modifier.fillMaxWidth(),
        shape = RoundedCornerShape(12.dp),
        colors = CardDefaults.cardColors(containerColor = Color.White)
    ) {
        Column(modifier = Modifier.padding(12.dp)) {
            Row(verticalAlignment = Alignment.CenterVertically) {
                Box(
                    modifier = Modifier
                        .size(28.dp)
                        .clip(CircleShape)
                        .background(DetailGreen.copy(alpha = 0.05f)),
                    contentAlignment = Alignment.Center
                ) {
                    val pic = reply.user?.profilePicture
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
                            text = (reply.user?.username ?: "U").take(1).uppercase(),
                            fontSize = 12.sp,
                            fontWeight = FontWeight.Bold,
                            color = DetailGreen
                        )
                    }
                }
                Spacer(modifier = Modifier.width(8.dp))
                Text(reply.user?.username ?: "User", fontSize = 13.sp, fontWeight = FontWeight.Bold, color = DetailPrimary)
                Spacer(modifier = Modifier.width(8.dp))
                Text(reply.createdAt, fontSize = 10.sp, color = DetailMuted)
            }
            Spacer(modifier = Modifier.height(8.dp))
            Text(reply.content, fontSize = 14.sp, color = DetailPrimary.copy(alpha = 0.8f))
        }
    }
}

@Composable
fun ReplyInputField(
    text: String,
    onTextChange: (String) -> Unit,
    onSend: () -> Unit,
    isSubmitting: Boolean
) {
    Surface(
        modifier = Modifier.fillMaxWidth().imePadding(),
        color = Color.White,
        tonalElevation = 8.dp,
        shadowElevation = 8.dp
    ) {
        Row(
            modifier = Modifier.padding(horizontal = 16.dp, vertical = 12.dp),
            verticalAlignment = Alignment.CenterVertically
        ) {
            OutlinedTextField(
                value = text,
                onValueChange = onTextChange,
                modifier = Modifier.weight(1f),
                placeholder = { Text("Tulis balasan...", fontSize = 14.sp) },
                shape = RoundedCornerShape(24.dp),
                colors = OutlinedTextFieldDefaults.colors(
                    focusedBorderColor = DetailGreen,
                    unfocusedBorderColor = Color.Transparent,
                    focusedContainerColor = DetailBackground,
                    unfocusedContainerColor = DetailBackground
                ),
                maxLines = 4
            )
            Spacer(modifier = Modifier.width(8.dp))
            IconButton(
                onClick = onSend,
                enabled = text.isNotBlank() && !isSubmitting,
                modifier = Modifier
                    .clip(CircleShape)
                    .background(if (text.isNotBlank()) DetailGreen else DetailMuted.copy(alpha = 0.2f))
            ) {
                if (isSubmitting) {
                    CircularProgressIndicator(modifier = Modifier.size(20.dp), color = Color.White, strokeWidth = 2.dp)
                } else {
                    Icon(Icons.AutoMirrored.Filled.Send, contentDescription = "Kirim", tint = Color.White)
                }
            }
        }
    }
}
