package com.example.al_kutub.ui.screens

import androidx.activity.compose.rememberLauncherForActivityResult
import androidx.activity.result.PickVisualMediaRequest
import androidx.activity.result.contract.ActivityResultContracts
import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.foundation.text.KeyboardOptions
import androidx.compose.foundation.verticalScroll
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.ArrowBack
import androidx.compose.material.icons.filled.PhotoCamera
import androidx.compose.material.icons.filled.Visibility
import androidx.compose.material.icons.filled.VisibilityOff
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.runtime.getValue
import androidx.compose.runtime.setValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.clip
import androidx.compose.ui.layout.ContentScale
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.input.KeyboardType
import androidx.compose.ui.text.input.PasswordVisualTransformation
import androidx.compose.ui.text.input.VisualTransformation
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.hilt.navigation.compose.hiltViewModel
import android.net.Uri
import coil.compose.AsyncImage
import com.example.al_kutub.ui.viewmodel.AccountUiState
import com.example.al_kutub.ui.theme.*
import com.example.al_kutub.ui.viewmodel.AccountViewModel

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun EditProfileScreen(
    onBack: () -> Unit,
    onSuccess: () -> Unit,
    viewModel: AccountViewModel = hiltViewModel()
) {
    val accountState by viewModel.accountState.collectAsState()
    val profile = when (val s = accountState) {
        is AccountUiState.Success -> s.data.profile
        else -> null
    }

    var username by remember(profile) { mutableStateOf(profile?.username ?: "") }
    var email by remember(profile) { mutableStateOf(profile?.email ?: "") }
    var deskripsi by remember(profile) { mutableStateOf(profile?.deskripsi ?: "") }
    var password by remember { mutableStateOf("") }
    var passwordConfirmation by remember { mutableStateOf("") }
    var passwordVisible by remember { mutableStateOf(false) }
    var selectedImageUri by remember { mutableStateOf<Uri?>(null) }
    var removePhoto by remember { mutableStateOf(false) }
    val updateProfileState by viewModel.updateProfileState.collectAsState()

    val pickImage = rememberLauncherForActivityResult(
        contract = ActivityResultContracts.PickVisualMedia()
    ) { uri ->
        if (uri != null) {
            selectedImageUri = uri
            removePhoto = false
        }
    }

    val onRemovePhoto = {
        when {
            selectedImageUri != null && profile?.profilePicture.isNullOrBlank() -> {
                selectedImageUri = null
                removePhoto = false
            }
            else -> {
                selectedImageUri = null
                removePhoto = true
            }
        }
    }

    LaunchedEffect(Unit) {
        viewModel.loadAccount()
    }

    LaunchedEffect(profile) {
        profile?.let { p ->
            username = p.username
            email = p.email
            deskripsi = p.deskripsi ?: ""
        }
    }

    LaunchedEffect(updateProfileState) {
        when (updateProfileState) {
            true -> {
                onSuccess()
                viewModel.resetUpdateProfileState()
            }
            false -> {
                viewModel.resetUpdateProfileState()
            }
            null -> {}
        }
    }

    Scaffold(
        contentWindowInsets = WindowInsets(0, 0, 0, 0),
        topBar = {
            TopAppBar(
                title = {
                    Text(
                        "Edit Profil",
                        fontWeight = FontWeight.SemiBold,
                        fontSize = 18.sp
                    )
                },
                navigationIcon = {
                    IconButton(onClick = onBack) {
                        Icon(
                            Icons.AutoMirrored.Filled.ArrowBack,
                            contentDescription = "Kembali"
                        )
                    }
                },
                colors = TopAppBarDefaults.topAppBarColors(
                    containerColor = MaterialTheme.colorScheme.surface,
                    titleContentColor = MaterialTheme.colorScheme.onSurface
                )
            )
        },
        containerColor = MaterialTheme.colorScheme.background
    ) { paddingValues ->
        when (accountState) {
            is AccountUiState.Loading -> {
                Box(
                    modifier = Modifier
                        .fillMaxSize()
                        .padding(paddingValues),
                    contentAlignment = Alignment.Center
                ) {
                    CircularProgressIndicator(color = TealMain)
                }
            }
            is AccountUiState.Error -> {
                Box(
                    modifier = Modifier
                        .fillMaxSize()
                        .padding(paddingValues),
                    contentAlignment = Alignment.Center
                ) {
                    Text((accountState as AccountUiState.Error).message)
                }
            }
            else -> ProfileFormContent(
                paddingValues = paddingValues,
                username = username,
                onUsernameChange = { username = it },
                email = email,
                onEmailChange = { email = it },
                deskripsi = deskripsi,
                onDeskripsiChange = { deskripsi = it },
                password = password,
                onPasswordChange = { password = it },
                passwordConfirmation = passwordConfirmation,
                onPasswordConfirmationChange = { passwordConfirmation = it },
                passwordVisible = passwordVisible,
                onPasswordVisibleToggle = { passwordVisible = !passwordVisible },
                serverProfilePictureUrl = profile?.profilePicture,
                selectedImageUri = selectedImageUri,
                removePhoto = removePhoto,
                onPickPhoto = {
                    pickImage.launch(
                        PickVisualMediaRequest(ActivityResultContracts.PickVisualMedia.ImageOnly)
                    )
                },
                onRemovePhoto = onRemovePhoto,
                updateProfile = {
                    if (password.isNotEmpty() && password != passwordConfirmation) return@ProfileFormContent
                    viewModel.updateProfile(
                        username = username.trim(),
                        email = email.trim(),
                        deskripsi = deskripsi.trim().ifBlank { null },
                        password = password.ifBlank { null },
                        passwordConfirmation = passwordConfirmation.ifBlank { null },
                        profilePictureUri = selectedImageUri.takeUnless { removePhoto },
                        removeProfilePicture = removePhoto
                    )
                }
            )
        }
    }
}

@Composable
private fun ProfileFormContent(
    paddingValues: PaddingValues,
    username: String,
    onUsernameChange: (String) -> Unit,
    email: String,
    onEmailChange: (String) -> Unit,
    deskripsi: String,
    onDeskripsiChange: (String) -> Unit,
    password: String,
    onPasswordChange: (String) -> Unit,
    passwordConfirmation: String,
    onPasswordConfirmationChange: (String) -> Unit,
    passwordVisible: Boolean,
    onPasswordVisibleToggle: () -> Unit,
    serverProfilePictureUrl: String?,
    selectedImageUri: Uri?,
    removePhoto: Boolean,
    onPickPhoto: () -> Unit,
    onRemovePhoto: () -> Unit,
    updateProfile: () -> Unit
) {
    val imageModel: Any? = when {
        selectedImageUri != null -> selectedImageUri
        removePhoto -> null
        !serverProfilePictureUrl.isNullOrBlank() -> serverProfilePictureUrl
        else -> null
    }
    val showRemove = selectedImageUri != null || !serverProfilePictureUrl.isNullOrBlank()

    Column(
            modifier = Modifier
                .fillMaxSize()
                .padding(paddingValues)
                .verticalScroll(rememberScrollState())
                .padding(16.dp)
        ) {
            Text(
                "Foto profil",
                style = MaterialTheme.typography.titleSmall.copy(fontWeight = FontWeight.SemiBold),
                modifier = Modifier.padding(bottom = 8.dp)
            )
            Row(
                modifier = Modifier.fillMaxWidth(),
                verticalAlignment = Alignment.CenterVertically,
                horizontalArrangement = Arrangement.spacedBy(16.dp)
            ) {
                Box(
                    modifier = Modifier
                        .size(96.dp)
                        .clip(CircleShape)
                        .background(TealMain.copy(alpha = 0.12f))
                        .clickable(onClick = onPickPhoto),
                    contentAlignment = Alignment.Center
                ) {
                    if (imageModel != null) {
                        AsyncImage(
                            model = imageModel,
                            contentDescription = "Foto profil",
                            modifier = Modifier.fillMaxSize(),
                            contentScale = ContentScale.Crop
                        )
                    } else {
                        Text(
                            text = username.firstOrNull()?.uppercase() ?: "U",
                            color = TealMain,
                            fontSize = 36.sp,
                            fontWeight = FontWeight.Bold
                        )
                    }
                    Box(
                        modifier = Modifier
                            .align(Alignment.BottomEnd)
                            .padding(4.dp)
                            .size(28.dp)
                            .clip(CircleShape)
                            .background(MaterialTheme.colorScheme.surface)
                            .clickable(onClick = onPickPhoto),
                        contentAlignment = Alignment.Center
                    ) {
                        Icon(
                            Icons.Default.PhotoCamera,
                            contentDescription = "Ganti foto",
                            modifier = Modifier.size(16.dp),
                            tint = TealMain
                        )
                    }
                }
                Column(modifier = Modifier.weight(1f)) {
                    TextButton(onClick = onPickPhoto) {
                        Text("Pilih dari galeri", fontWeight = FontWeight.SemiBold)
                    }
                    if (showRemove) {
                        TextButton(onClick = onRemovePhoto) {
                            Text("Hapus foto", color = ErrorRed, fontWeight = FontWeight.Medium)
                        }
                    }
                    Text(
                        "JPG atau PNG, maks. 2 MB",
                        style = MaterialTheme.typography.bodySmall,
                        color = MaterialTheme.colorScheme.onSurfaceVariant
                    )
                }
            }

            Spacer(modifier = Modifier.height(20.dp))

            OutlinedTextField(
                value = username,
                onValueChange = onUsernameChange,
                label = { Text("Username") },
                modifier = Modifier
                    .fillMaxWidth()
                    .padding(bottom = 12.dp),
                shape = RoundedCornerShape(16.dp),
                singleLine = true
            )

            OutlinedTextField(
                value = email,
                onValueChange = onEmailChange,
                label = { Text("Email") },
                modifier = Modifier
                    .fillMaxWidth()
                    .padding(bottom = 12.dp),
                shape = RoundedCornerShape(16.dp),
                keyboardOptions = KeyboardOptions(keyboardType = KeyboardType.Email),
                singleLine = true
            )

            OutlinedTextField(
                value = deskripsi,
                onValueChange = onDeskripsiChange,
                label = { Text("Deskripsi (opsional)") },
                modifier = Modifier
                    .fillMaxWidth()
                    .padding(bottom = 12.dp)
                    .height(120.dp),
                shape = RoundedCornerShape(16.dp),
                maxLines = 4
            )

            Text(
                "Ubah Password (opsional)",
                style = MaterialTheme.typography.titleSmall.copy(
                    color = MaterialTheme.colorScheme.onSurfaceVariant,
                    fontWeight = FontWeight.Medium
                ),
                modifier = Modifier.padding(top = 8.dp, bottom = 8.dp)
            )

            OutlinedTextField(
                value = password,
                onValueChange = onPasswordChange,
                label = { Text("Password Baru") },
                modifier = Modifier
                    .fillMaxWidth()
                    .padding(bottom = 12.dp),
                shape = RoundedCornerShape(16.dp),
                visualTransformation = if (passwordVisible) VisualTransformation.None else PasswordVisualTransformation(),
                keyboardOptions = KeyboardOptions(keyboardType = KeyboardType.Password),
                trailingIcon = {
                    IconButton(onClick = onPasswordVisibleToggle) {
                        Icon(
                            if (passwordVisible) Icons.Default.VisibilityOff else Icons.Default.Visibility,
                            contentDescription = if (passwordVisible) "Sembunyikan" else "Tampilkan"
                        )
                    }
                },
                singleLine = true
            )

            OutlinedTextField(
                value = passwordConfirmation,
                onValueChange = onPasswordConfirmationChange,
                label = { Text("Konfirmasi Password") },
                modifier = Modifier
                    .fillMaxWidth()
                    .padding(bottom = 24.dp),
                shape = RoundedCornerShape(16.dp),
                visualTransformation = if (passwordVisible) VisualTransformation.None else PasswordVisualTransformation(),
                keyboardOptions = KeyboardOptions(keyboardType = KeyboardType.Password),
                singleLine = true
            )

            Button(
                onClick = updateProfile,
                modifier = Modifier
                    .fillMaxWidth()
                    .height(52.dp),
                shape = RoundedCornerShape(14.dp),
                colors = ButtonDefaults.buttonColors(containerColor = TealMain)
            ) {
                Text(
                    "Simpan",
                    fontWeight = FontWeight.SemiBold,
                    fontSize = 16.sp
                )
            }

            if (password.isNotEmpty() && password != passwordConfirmation) {
                Text(
                    "Password dan konfirmasi harus sama",
                    color = ErrorRed,
                    style = MaterialTheme.typography.bodySmall,
                    modifier = Modifier.padding(top = 8.dp)
                )
            }
        }
}
