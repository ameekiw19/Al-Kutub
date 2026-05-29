# Design Document: Security & Performance Enhancement

## Overview

The Security & Performance Enhancement feature is a comprehensive system upgrade for the Al-Kutub platform that addresses enterprise-level security requirements and performance optimization needs. This design implements a multi-layered security architecture with advanced rate limiting, IP blocking, password enforcement, session management, and real-time monitoring capabilities, while simultaneously optimizing database queries, implementing Redis caching, CDN integration, and API response optimization.

The system is designed to integrate seamlessly with the existing Laravel 8 backend and Android native application, enhancing security posture while significantly improving performance across all user touchpoints. The architecture follows security-by-design principles and implements performance optimization at every layer of the application stack.

### Key Design Principles

1. **Defense in Depth**: Multiple layers of security controls working together
2. **Performance by Design**: Optimization built into every component
3. **Scalability**: Horizontal scaling capabilities through Redis and CDN
4. **Monitoring & Observability**: Comprehensive logging and real-time monitoring
5. **Backward Compatibility**: Seamless integration with existing Al-Kutub system
6. **Progressive Enhancement**: Graceful degradation when components are unavailable

## Architecture

### System Architecture Overview

```mermaid
graph TB
    subgraph "Client Layer"
        A[Android App]
        B[Web Browser]
    end
    
    subgraph "CDN Layer"
        C[CloudFlare CDN]
        D[Static Assets]
        E[Image Cache]
    end
    
    subgraph "Load Balancer & Security"
        F[Load Balancer]
        G[Rate Limiter]
        H[IP Blocker]
        I[DDoS Protection]
    end
    
    subgraph "Application Layer"
        J[Laravel 8 Backend]
        K[Security Middleware Stack]
        L[API Controllers]
        M[Background Jobs]
    end
    
    subgraph "Caching Layer"
        N[Redis Cluster]
        O[Session Store]
        P[Rate Limit Store]
        Q[Cache Manager]
    end
    
    subgraph "Database Layer"
        R[MySQL Primary]
        S[MySQL Read Replica]
        T[Query Optimizer]
    end
    
    subgraph "Monitoring & Security"
        U[Security Dashboard]
        V[Performance Monitor]
        W[Alert System]
        X[Audit Logger]
    end
    
    A --> C
    B --> C
    C --> F
    F --> G
    G --> H
    H --> J
    J --> K
    K --> L
    L --> N
    L --> R
    N --> O
    N --> P
    N --> Q
    R --> S
    J --> M
    M --> T
    K --> U
    L --> V
    V --> W
    K --> X
```

### Security Architecture

The security architecture implements a comprehensive defense-in-depth strategy:

#### 1. Perimeter Security
- **CDN-Level Protection**: DDoS mitigation and geographic filtering
- **Load Balancer Security**: SSL termination and basic attack filtering
- **Rate Limiting Gateway**: Per-endpoint and per-user rate limiting

#### 2. Application Security
- **Authentication Layer**: Enhanced password policies and session management
- **Authorization Layer**: Role-based access control with fine-grained permissions
- **Input Validation**: Comprehensive sanitization and validation
- **Output Encoding**: XSS prevention and secure response formatting

#### 3. Data Security
- **Encryption at Rest**: Database encryption for sensitive data
- **Encryption in Transit**: TLS 1.3 for all communications
- **Access Logging**: Comprehensive audit trails
- **Data Masking**: Sensitive data protection in logs and responses

### Performance Architecture

The performance architecture focuses on optimization at every layer:

#### 1. Frontend Optimization
- **Lazy Loading**: Progressive content loading
- **Image Optimization**: Multi-format, multi-size image serving
- **Asset Optimization**: Minification, compression, and bundling

#### 2. Application Optimization
- **Query Optimization**: N+1 problem elimination and index optimization
- **Caching Strategy**: Multi-level caching with intelligent invalidation
- **Background Processing**: Asynchronous job processing for heavy operations

#### 3. Infrastructure Optimization
- **CDN Integration**: Global content distribution
- **Database Optimization**: Read replicas and connection pooling
- **Redis Clustering**: Distributed caching for horizontal scaling

## Components and Interfaces

### 1. Rate Limiting System

#### RateLimiterMiddleware
```php
class RateLimiterMiddleware
{
    public function handle(Request $request, Closure $next, string $key = null): Response
    public function resolveRequestSignature(Request $request): string
    public function tooManyAttempts(Request $request, int $maxAttempts): bool
    public function calculateRemainingAttempts(string $key, int $maxAttempts): int
    public function availableAt(string $key): Carbon
    public function clear(string $key): void
}
```

#### RateLimitService
```php
class RateLimitService
{
    public function checkLimit(string $key, int $maxAttempts, int $decayMinutes): bool
    public function hit(string $key, int $decayMinutes = 60): int
    public function attempts(string $key): int
    public function resetAttempts(string $key): bool
    public function retriesLeft(string $key, int $maxAttempts): int
    public function clear(string $key): bool
    public function availableAt(string $key): int
}
```

### 2. IP Blocking System

#### IPBlockerMiddleware
```php
class IPBlockerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    public function isBlocked(string $ip): bool
    public function shouldBlock(string $ip): bool
    public function blockIP(string $ip, string $reason, int $duration = null): void
    public function unblockIP(string $ip): void
}
```

#### IPBlockingService
```php
class IPBlockingService
{
    public function blockIP(string $ip, string $reason, int $duration = null): BlockedIP
    public function unblockIP(string $ip): bool
    public function isBlocked(string $ip): bool
    public function isWhitelisted(string $ip): bool
    public function addToWhitelist(string $ip): void
    public function removeFromWhitelist(string $ip): void
    public function getBlockedIPs(array $filters = []): Collection
    public function cleanupExpiredBlocks(): int
}
```

### 3. Password Validation System

#### PasswordValidator
```php
class PasswordValidator
{
    public function validate(string $password, User $user = null): ValidationResult
    public function checkStrength(string $password): StrengthScore
    public function checkCommonPasswords(string $password): bool
    public function checkPersonalInfo(string $password, User $user): bool
    public function checkHistory(string $password, User $user): bool
    public function generateStrengthFeedback(string $password): array
}
```

#### PasswordPolicy
```php
class PasswordPolicy
{
    public function getMinLength(): int
    public function requiresUppercase(): bool
    public function requiresLowercase(): bool
    public function requiresNumbers(): bool
    public function requiresSpecialChars(): bool
    public function getHistoryLimit(): int
    public function getExpirationDays(): int
}
```

### 4. Session Management System

#### SessionManager
```php
class SessionManager
{
    public function createSession(User $user, array $metadata = []): Session
    public function validateSession(string $sessionId): bool
    public function extendSession(string $sessionId): bool
    public function invalidateSession(string $sessionId): void
    public function invalidateAllUserSessions(int $userId): void
    public function getSessionTimeout(User $user): int
    public function checkIdleTimeout(string $sessionId): bool
    public function getActiveSessions(int $userId): Collection
}
```

### 5. Security Monitoring System

#### SecurityMonitor
```php
class SecurityMonitor
{
    public function logSecurityEvent(string $event, array $data): void
    public function detectSuspiciousActivity(string $ip, string $userAgent): bool
    public function generateSecurityAlert(string $type, array $data): void
    public function getSecurityMetrics(Carbon $from, Carbon $to): array
    public function getTopThreats(int $limit = 10): Collection
    public function exportSecurityReport(Carbon $from, Carbon $to): string
}
```

### 6. Cache Management System

#### CacheManager
```php
class CacheManager
{
    public function remember(string $key, int $ttl, Closure $callback): mixed
    public function forget(string $key): bool
    public function flush(string $pattern = null): bool
    public function tags(array $tags): TaggedCache
    public function invalidateByTags(array $tags): bool
    public function getStats(): CacheStats
    public function warmCache(array $keys): void
}
```

### 7. Image Optimization System

#### ImageProcessor
```php
class ImageProcessor
{
    public function optimize(UploadedFile $image): ProcessedImage
    public function generateSizes(string $imagePath, array $sizes): array
    public function convertToWebP(string $imagePath): string
    public function compressImage(string $imagePath, int $quality = 85): string
    public function generateThumbnail(string $imagePath, int $width, int $height): string
    public function batchOptimize(array $imagePaths): BatchResult
}
```

### 8. API Optimization System

#### APIOptimizer
```php
class APIOptimizer
{
    public function paginate(Builder $query, int $perPage = 15): LengthAwarePaginator
    public function selectFields(Builder $query, array $fields): Builder
    public function compressResponse(Response $response): Response
    public function addCacheHeaders(Response $response, int $ttl): Response
    public function optimizeIncludes(Builder $query, array $includes): Builder
    public function measureResponseTime(Request $request, Response $response): void
}
```

## Data Models

### Security Models

#### BlockedIP Model
```php
class BlockedIP extends Model
{
    protected $fillable = [
        'ip_address',
        'reason',
        'blocked_at',
        'expires_at',
        'blocked_by',
        'is_permanent',
        'attempt_count',
        'last_attempt_at'
    ];
    
    protected $casts = [
        'blocked_at' => 'datetime',
        'expires_at' => 'datetime',
        'last_attempt_at' => 'datetime',
        'is_permanent' => 'boolean'
    ];
}
```

#### SecurityEvent Model
```php
class SecurityEvent extends Model
{
    protected $fillable = [
        'event_type',
        'ip_address',
        'user_id',
        'user_agent',
        'request_data',
        'severity',
        'description',
        'metadata'
    ];
    
    protected $casts = [
        'request_data' => 'array',
        'metadata' => 'array',
        'created_at' => 'datetime'
    ];
}
```

#### PasswordHistory Model
```php
class PasswordHistory extends Model
{
    protected $fillable = [
        'user_id',
        'password_hash',
        'created_at'
    ];
    
    protected $hidden = [
        'password_hash'
    ];
}
```

#### SessionLog Model
```php
class SessionLog extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'ip_address',
        'user_agent',
        'started_at',
        'last_activity',
        'ended_at',
        'end_reason'
    ];
    
    protected $casts = [
        'started_at' => 'datetime',
        'last_activity' => 'datetime',
        'ended_at' => 'datetime'
    ];
}
```

### Performance Models

#### CacheMetrics Model
```php
class CacheMetrics extends Model
{
    protected $fillable = [
        'cache_key',
        'hit_count',
        'miss_count',
        'last_hit_at',
        'created_at',
        'expires_at',
        'size_bytes'
    ];
    
    protected $casts = [
        'last_hit_at' => 'datetime',
        'expires_at' => 'datetime'
    ];
}
```

#### QueryPerformance Model
```php
class QueryPerformance extends Model
{
    protected $fillable = [
        'query_hash',
        'query_sql',
        'execution_time',
        'memory_usage',
        'rows_examined',
        'rows_returned',
        'endpoint',
        'user_id'
    ];
    
    protected $casts = [
        'execution_time' => 'float',
        'memory_usage' => 'integer',
        'created_at' => 'datetime'
    ];
}
```

### Database Schema Changes

#### Rate Limiting Tables
```sql
CREATE TABLE rate_limits (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    key_hash VARCHAR(64) NOT NULL,
    hits INTEGER NOT NULL DEFAULT 0,
    reset_time TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key_hash (key_hash),
    INDEX idx_reset_time (reset_time)
);

CREATE TABLE blocked_ips (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    reason VARCHAR(255) NOT NULL,
    blocked_at TIMESTAMP NOT NULL,
    expires_at TIMESTAMP NULL,
    blocked_by BIGINT UNSIGNED NULL,
    is_permanent BOOLEAN DEFAULT FALSE,
    attempt_count INTEGER DEFAULT 0,
    last_attempt_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_ip (ip_address),
    INDEX idx_expires_at (expires_at),
    INDEX idx_blocked_at (blocked_at),
    FOREIGN KEY (blocked_by) REFERENCES users(id) ON DELETE SET NULL
);
```

#### Security Audit Tables
```sql
CREATE TABLE security_events (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_type VARCHAR(50) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_id BIGINT UNSIGNED NULL,
    user_agent TEXT NULL,
    request_data JSON NULL,
    severity ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    description TEXT NULL,
    metadata JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_event_type (event_type),
    INDEX idx_ip_address (ip_address),
    INDEX idx_user_id (user_id),
    INDEX idx_severity (severity),
    INDEX idx_created_at (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE password_histories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE session_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    session_id VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT NULL,
    started_at TIMESTAMP NOT NULL,
    last_activity TIMESTAMP NOT NULL,
    ended_at TIMESTAMP NULL,
    end_reason VARCHAR(50) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_session_id (session_id),
    INDEX idx_started_at (started_at),
    INDEX idx_last_activity (last_activity),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

#### Performance Monitoring Tables
```sql
CREATE TABLE cache_metrics (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cache_key VARCHAR(255) NOT NULL,
    hit_count BIGINT DEFAULT 0,
    miss_count BIGINT DEFAULT 0,
    last_hit_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    size_bytes BIGINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_cache_key (cache_key),
    INDEX idx_last_hit_at (last_hit_at),
    INDEX idx_expires_at (expires_at)
);

CREATE TABLE query_performance (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    query_hash VARCHAR(64) NOT NULL,
    query_sql TEXT NOT NULL,
    execution_time DECIMAL(10,4) NOT NULL,
    memory_usage BIGINT NOT NULL,
    rows_examined BIGINT DEFAULT 0,
    rows_returned BIGINT DEFAULT 0,
    endpoint VARCHAR(255) NULL,
    user_id BIGINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_query_hash (query_hash),
    INDEX idx_execution_time (execution_time),
    INDEX idx_endpoint (endpoint),
    INDEX idx_created_at (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
```

#### Database Indexes for Performance
```sql
-- Existing table optimizations
ALTER TABLE users ADD INDEX idx_email_verified (email, email_verified_at);
ALTER TABLE users ADD INDEX idx_role_status (role, status);
ALTER TABLE users ADD INDEX idx_last_login (last_login_at);

ALTER TABLE kitabs ADD INDEX idx_category_status (category_id, status);
ALTER TABLE kitabs ADD INDEX idx_author_title (author, title(50));
ALTER TABLE kitabs ADD INDEX idx_created_views (created_at, views);

ALTER TABLE bookmarks ADD INDEX idx_user_kitab (user_id, kitab_id);
ALTER TABLE bookmarks ADD INDEX idx_created_at (created_at);

ALTER TABLE ratings ADD INDEX idx_kitab_rating (kitab_id, rating);
ALTER TABLE ratings ADD INDEX idx_user_created (user_id, created_at);

ALTER TABLE comments ADD INDEX idx_kitab_parent (kitab_id, parent_id);
ALTER TABLE comments ADD INDEX idx_user_created (user_id, created_at);

ALTER TABLE histories ADD INDEX idx_user_kitab_page (user_id, kitab_id, current_page);
ALTER TABLE histories ADD INDEX idx_last_read (last_read_at);
```

## Redis Caching Architecture

### Cache Strategy Design

The Redis caching architecture implements a multi-layered caching strategy with intelligent invalidation and warming mechanisms:

#### 1. Cache Layers

```mermaid
graph TB
    subgraph "Application Layer"
        A[Controller]
        B[Service Layer]
        C[Repository Layer]
    end
    
    subgraph "Cache Layers"
        D[L1: Application Cache]
        E[L2: Redis Cache]
        F[L3: Database]
    end
    
    subgraph "Cache Types"
        G[Session Cache]
        H[Query Cache]
        I[Object Cache]
        J[Fragment Cache]
    end
    
    A --> D
    D --> E
    E --> F
    E --> G
    E --> H
    E --> I
    E --> J
```

#### 2. Cache Configuration

```php
// config/cache.php additions
'redis_clusters' => [
    'default' => [
        'sessions' => [
            'host' => env('REDIS_SESSION_HOST', '127.0.0.1'),
            'port' => env('REDIS_SESSION_PORT', 6379),
            'database' => 0,
        ],
        'cache' => [
            'host' => env('REDIS_CACHE_HOST', '127.0.0.1'),
            'port' => env('REDIS_CACHE_PORT', 6379),
            'database' => 1,
        ],
        'rate_limiting' => [
            'host' => env('REDIS_RATE_LIMIT_HOST', '127.0.0.1'),
            'port' => env('REDIS_RATE_LIMIT_PORT', 6379),
            'database' => 2,
        ],
    ],
],

'cache_strategies' => [
    'kitabs' => [
        'ttl' => 3600, // 1 hour
        'tags' => ['kitabs', 'content'],
        'invalidation' => 'tag_based',
    ],
    'users' => [
        'ttl' => 1800, // 30 minutes
        'tags' => ['users', 'auth'],
        'invalidation' => 'manual',
    ],
    'search_results' => [
        'ttl' => 900, // 15 minutes
        'tags' => ['search'],
        'invalidation' => 'time_based',
    ],
],
```

#### 3. Cache Invalidation Strategy

```php
class CacheInvalidationService
{
    public function invalidateKitab(int $kitabId): void
    {
        $tags = [
            "kitab:{$kitabId}",
            'kitabs',
            'search_results',
            'featured_content'
        ];
        
        Cache::tags($tags)->flush();
        $this->warmCriticalCache($kitabId);
    }
    
    public function invalidateUser(int $userId): void
    {
        $tags = [
            "user:{$userId}",
            'users',
            'user_preferences'
        ];
        
        Cache::tags($tags)->flush();
    }
    
    private function warmCriticalCache(int $kitabId): void
    {
        dispatch(new WarmKitabCacheJob($kitabId));
    }
}
```

## CDN Integration Design

### CDN Architecture

```mermaid
graph TB
    subgraph "Global CDN Network"
        A[CloudFlare Edge Servers]
        B[Regional Cache Nodes]
        C[Origin Shield]
    end
    
    subgraph "Origin Server"
        D[Laravel Application]
        E[Static Assets]
        F[Image Storage]
    end
    
    subgraph "Asset Types"
        G[CSS/JS Bundles]
        H[Images/Media]
        I[Fonts/Icons]
        J[API Responses]
    end
    
    A --> B
    B --> C
    C --> D
    D --> E
    D --> F
    E --> G
    F --> H
    E --> I
    D --> J
```

### CDN Configuration

```php
// config/cdn.php
return [
    'default' => 'cloudflare',
    
    'providers' => [
        'cloudflare' => [
            'base_url' => env('CDN_BASE_URL', 'https://cdn.alkutub.com'),
            'zone_id' => env('CLOUDFLARE_ZONE_ID'),
            'api_token' => env('CLOUDFLARE_API_TOKEN'),
            'cache_ttl' => [
                'images' => 2592000, // 30 days
                'css' => 604800,     // 7 days
                'js' => 604800,      // 7 days
                'fonts' => 2592000,  // 30 days
            ],
        ],
    ],
    
    'asset_versioning' => [
        'enabled' => true,
        'strategy' => 'hash', // hash, timestamp, version
        'manifest_path' => public_path('mix-manifest.json'),
    ],
    
    'purge_on_deploy' => true,
    'compression' => [
        'gzip' => true,
        'brotli' => true,
    ],
];
```

### Asset Optimization Pipeline

```php
class AssetOptimizationService
{
    public function optimizeAndDeploy(): void
    {
        // 1. Minify CSS/JS
        $this->minifyAssets();
        
        // 2. Generate asset hashes
        $this->generateAssetHashes();
        
        // 3. Upload to CDN
        $this->uploadToCDN();
        
        // 4. Update manifest
        $this->updateManifest();
        
        // 5. Purge CDN cache
        $this->purgeCDNCache();
    }
    
    private function minifyAssets(): void
    {
        // CSS minification
        $css = file_get_contents(public_path('css/app.css'));
        $minified = $this->minifyCSS($css);
        file_put_contents(public_path('css/app.min.css'), $minified);
        
        // JS minification
        $js = file_get_contents(public_path('js/app.js'));
        $minified = $this->minifyJS($js);
        file_put_contents(public_path('js/app.min.js'), $minified);
    }
}
```

## API Optimization Patterns

### Response Optimization Strategy

```php
class APIResponseOptimizer
{
    public function optimizeResponse(Request $request, $data): JsonResponse
    {
        // 1. Field selection
        if ($request->has('fields')) {
            $data = $this->selectFields($data, $request->get('fields'));
        }
        
        // 2. Pagination
        if (is_array($data) || $data instanceof Collection) {
            $data = $this->paginateIfNeeded($request, $data);
        }
        
        // 3. Compression
        $response = response()->json($data);
        
        if ($this->shouldCompress($request)) {
            $response = $this->compressResponse($response);
        }
        
        // 4. Cache headers
        $response = $this->addCacheHeaders($response, $request);
        
        return $response;
    }
    
    private function selectFields($data, string $fields): array
    {
        $selectedFields = explode(',', $fields);
        
        if ($data instanceof Collection) {
            return $data->map(function ($item) use ($selectedFields) {
                return collect($item)->only($selectedFields)->toArray();
            })->toArray();
        }
        
        return collect($data)->only($selectedFields)->toArray();
    }
}
```

### Batch API Endpoints

```php
class BatchAPIController extends Controller
{
    public function batchKitabs(Request $request): JsonResponse
    {
        $kitabIds = $request->input('kitab_ids', []);
        $fields = $request->input('fields', '*');
        
        $kitabs = Cache::remember(
            "batch_kitabs:" . md5(serialize($kitabIds) . $fields),
            3600,
            function () use ($kitabIds, $fields) {
                return Kitab::whereIn('id', $kitabIds)
                    ->select($fields === '*' ? ['*'] : explode(',', $fields))
                    ->get();
            }
        );
        
        return $this->optimizeResponse($request, $kitabs);
    }
    
    public function batchUserData(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $data = Cache::remember(
            "user_batch_data:{$user->id}",
            1800,
            function () use ($user) {
                return [
                    'profile' => $user->only(['id', 'name', 'email', 'avatar']),
                    'bookmarks' => $user->bookmarks()->with('kitab:id,title,author')->get(),
                    'reading_progress' => $user->histories()->with('kitab:id,title')->latest()->take(10)->get(),
                    'notifications' => $user->notifications()->unread()->take(5)->get(),
                ];
            }
        );
        
        return $this->optimizeResponse($request, $data);
    }
}
```

## Image Processing Pipeline

### Image Optimization Workflow

```mermaid
graph TB
    A[Image Upload] --> B[Validation]
    B --> C[Original Storage]
    C --> D[Background Processing]
    D --> E[Format Conversion]
    E --> F[Size Generation]
    F --> G[Compression]
    G --> H[CDN Upload]
    H --> I[Database Update]
    I --> J[Cache Warming]
    
    subgraph "Size Variants"
        K[Thumbnail 150x150]
        L[Small 300x400]
        M[Medium 600x800]
        N[Large 1200x1600]
    end
    
    F --> K
    F --> L
    F --> M
    F --> N
```

### Image Processing Service

```php
class ImageProcessingService
{
    private array $sizes = [
        'thumbnail' => ['width' => 150, 'height' => 150],
        'small' => ['width' => 300, 'height' => 400],
        'medium' => ['width' => 600, 'height' => 800],
        'large' => ['width' => 1200, 'height' => 1600],
    ];
    
    public function processImage(UploadedFile $image, string $type = 'kitab_cover'): ProcessedImage
    {
        $originalPath = $this->storeOriginal($image, $type);
        
        $processedImage = new ProcessedImage([
            'original_path' => $originalPath,
            'type' => $type,
            'original_size' => $image->getSize(),
            'mime_type' => $image->getMimeType(),
        ]);
        
        // Process in background
        dispatch(new ProcessImageJob($processedImage->id));
        
        return $processedImage;
    }
    
    public function generateVariants(ProcessedImage $image): array
    {
        $variants = [];
        
        foreach ($this->sizes as $sizeName => $dimensions) {
            // Generate JPEG variant
            $jpegPath = $this->resizeImage(
                $image->original_path,
                $dimensions['width'],
                $dimensions['height'],
                'jpeg'
            );
            
            // Generate WebP variant
            $webpPath = $this->resizeImage(
                $image->original_path,
                $dimensions['width'],
                $dimensions['height'],
                'webp'
            );
            
            $variants[$sizeName] = [
                'jpeg' => $jpegPath,
                'webp' => $webpPath,
            ];
        }
        
        return $variants;
    }
    
    private function resizeImage(string $sourcePath, int $width, int $height, string $format): string
    {
        $image = Image::make($sourcePath);
        
        // Maintain aspect ratio
        $image->resize($width, $height, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });
        
        // Apply compression based on format
        if ($format === 'jpeg') {
            $image->encode('jpg', 85);
        } elseif ($format === 'webp') {
            $image->encode('webp', 80);
        }
        
        $filename = $this->generateFilename($format);
        $path = storage_path("app/images/processed/{$filename}");
        
        $image->save($path);
        
        return $path;
    }
}
```

### Lazy Loading Implementation

```php
class LazyLoadingService
{
    public function generateImageHTML(ProcessedImage $image, array $attributes = []): string
    {
        $variants = $image->variants;
        
        $srcset = [];
        $webpSrcset = [];
        
        foreach ($variants as $size => $paths) {
            $width = $this->sizes[$size]['width'];
            $srcset[] = "{$paths['jpeg']} {$width}w";
            $webpSrcset[] = "{$paths['webp']} {$width}w";
        }
        
        $defaultSrc = $variants['medium']['jpeg'] ?? $variants['small']['jpeg'];
        $placeholder = $this->generatePlaceholder($image);
        
        return view('components.lazy-image', [
            'src' => $defaultSrc,
            'srcset' => implode(', ', $srcset),
            'webpSrcset' => implode(', ', $webpSrcset),
            'placeholder' => $placeholder,
            'alt' => $attributes['alt'] ?? '',
            'class' => $attributes['class'] ?? '',
        ])->render();
    }
    
    private function generatePlaceholder(ProcessedImage $image): string
    {
        // Generate a low-quality placeholder
        $placeholder = Image::make($image->original_path)
            ->resize(20, 20)
            ->blur(5)
            ->encode('data-url');
            
        return $placeholder;
    }
}
```

## Integration Points

### 1. Al-Kutub Authentication System Integration

The security enhancements integrate seamlessly with the existing authentication system:

```php
// Enhanced User Model
class User extends Authenticatable
{
    // Existing functionality preserved
    
    // New security relationships
    public function passwordHistories()
    {
        return $this->hasMany(PasswordHistory::class);
    }
    
    public function sessionLogs()
    {
        return $this->hasMany(SessionLog::class);
    }
    
    public function securityEvents()
    {
        return $this->hasMany(SecurityEvent::class);
    }
    
    // Enhanced password validation
    public function setPasswordAttribute($value)
    {
        $validator = app(PasswordValidator::class);
        $result = $validator->validate($value, $this);
        
        if (!$result->isValid()) {
            throw new ValidationException($result->getErrors());
        }
        
        // Store in password history
        if ($this->exists) {
            $this->passwordHistories()->create([
                'password_hash' => $this->password,
            ]);
        }
        
        $this->attributes['password'] = Hash::make($value);
        $this->attributes['password_changed_at'] = now();
    }
}
```

### 2. Analytics Dashboard Integration

```php
class SecurityDashboardController extends Controller
{
    public function index()
    {
        $metrics = [
            'security_events' => $this->getSecurityMetrics(),
            'performance_metrics' => $this->getPerformanceMetrics(),
            'system_health' => $this->getSystemHealth(),
        ];
        
        return view('admin.security-dashboard', compact('metrics'));
    }
    
    private function getSecurityMetrics(): array
    {
        return [
            'failed_logins_24h' => FailedLoginAttempt::where('created_at', '>=', now()->subDay())->count(),
            'blocked_ips' => BlockedIP::where('expires_at', '>', now())->orWhereNull('expires_at')->count(),
            'security_events_24h' => SecurityEvent::where('created_at', '>=', now()->subDay())->count(),
            'active_sessions' => SessionLog::whereNull('ended_at')->count(),
        ];
    }
    
    private function getPerformanceMetrics(): array
    {
        return [
            'avg_response_time' => QueryPerformance::where('created_at', '>=', now()->subHour())
                ->avg('execution_time'),
            'cache_hit_rate' => $this->calculateCacheHitRate(),
            'slow_queries' => QueryPerformance::where('execution_time', '>', 1.0)
                ->where('created_at', '>=', now()->subDay())
                ->count(),
        ];
    }
}
```

### 3. Mobile App API Integration

The API optimizations maintain backward compatibility while providing enhanced performance:

```php
// Enhanced API Controllers
class KitabController extends Controller
{
    public function index(Request $request)
    {
        $query = Kitab::with(['category', 'ratings']);
        
        // Apply filters
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }
        
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%');
        }
        
        // Optimize with caching
        $cacheKey = 'kitabs:' . md5($request->getQueryString());
        $kitabs = Cache::remember($cacheKey, 900, function () use ($query) {
            return $query->paginate(15);
        });
        
        // Apply API optimizations
        return app(APIOptimizer::class)->optimizeResponse($request, $kitabs);
    }
    
    public function show(Request $request, Kitab $kitab)
    {
        // Load relationships efficiently
        $kitab->load([
            'category',
            'ratings' => function ($query) {
                $query->select('kitab_id', 'rating', 'user_id', 'created_at')
                      ->with('user:id,name')
                      ->latest()
                      ->take(10);
            },
            'comments' => function ($query) {
                $query->whereNull('parent_id')
                      ->with(['user:id,name', 'replies.user:id,name'])
                      ->latest()
                      ->take(5);
            }
        ]);
        
        // Track view
        $kitab->increment('views');
        
        return app(APIOptimizer::class)->optimizeResponse($request, $kitab);
    }
}
```

### 4. Firebase Notifications Integration

Enhanced security for push notifications:

```php
class SecureNotificationService
{
    public function sendSecureNotification(User $user, array $data): void
    {
        // Validate user session
        if (!$this->validateUserSession($user)) {
            throw new SecurityException('Invalid user session');
        }
        
        // Encrypt sensitive data
        $encryptedData = $this->encryptNotificationData($data);
        
        // Send through existing FCM service
        $fcmService = app(FCMService::class);
        $fcmService->sendToUser($user, $encryptedData);
        
        // Log notification for audit
        SecurityEvent::create([
            'event_type' => 'notification_sent',
            'user_id' => $user->id,
            'description' => 'Push notification sent',
            'metadata' => [
                'notification_type' => $data['type'] ?? 'general',
                'encrypted' => true,
            ],
        ]);
    }
    
    private function encryptNotificationData(array $data): array
    {
        if (isset($data['sensitive_content'])) {
            $data['sensitive_content'] = encrypt($data['sensitive_content']);
        }
        
        return $data;
    }
}
```
## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Rate Limit Enforcement

*For any* endpoint configuration and user type (authenticated, anonymous, role-based), the rate limiter SHALL enforce the configured limits and return HTTP 429 with retry-after header when limits are exceeded, while maintaining whitelist exceptions and resetting counters according to configured time windows.

**Validates: Requirements 1.1, 1.2, 1.3, 1.4, 1.7, 1.8**

### Property 2: Rate Limit Persistence and Logging

*For any* rate limiting operation, the system SHALL persist counters in Redis and log all violations with appropriate metadata for security monitoring.

**Validates: Requirements 1.5, 1.6**

### Property 3: IP Blocking Enforcement

*For any* IP address with failed login attempts exceeding configured thresholds, the system SHALL automatically block the IP for the configured duration and prevent all requests, while implementing progressive blocking for repeat offenders and maintaining whitelist protection.

**Validates: Requirements 2.1, 2.2, 2.7**

### Property 4: IP Blocking Management and Alerting

*For any* IP blocking activity (automatic or manual), the system SHALL log the activity with timestamps and reasons, send real-time alerts for suspicious patterns, and provide manual block/unblock functionality while protecting whitelisted IPs.

**Validates: Requirements 2.3, 2.4, 2.5, 2.6**

### Property 5: Password Strength Validation

*For any* password input, the system SHALL enforce minimum length of 8 characters, require uppercase/lowercase/number/special character composition, prevent common passwords and personal information usage, and provide real-time strength feedback.

**Validates: Requirements 3.1, 3.2, 3.3, 3.4, 3.5**

### Property 6: Password History and Expiration

*For any* user password change, the system SHALL prevent reuse of the last 5 passwords and enforce 90-day expiration for admin users.

**Validates: Requirements 3.6, 3.7**

### Property 7: Session Timeout Management

*For any* user session, the system SHALL apply role-based timeout durations, implement both idle and absolute timeouts, provide 5-minute expiration warnings, and support session extension for active users.

**Validates: Requirements 4.1, 4.2, 4.3, 4.4**

### Property 8: Session Security and Lifecycle

*For any* session event (expiration, password change, remember me), the system SHALL handle automatic logout, log timeout events, extend duration for remember me, and invalidate all sessions on password change.

**Validates: Requirements 4.5, 4.6, 4.7, 4.8**

### Property 9: Login Attempt Monitoring

*For any* login attempt (successful or failed), the system SHALL track attempts per user and IP, implement progressive delays for multiple failures, automatically lock accounts after threshold breaches, and provide administrator unlock functionality.

**Validates: Requirements 5.1, 5.3, 5.4, 5.5, 5.6**

### Property 10: Distributed Attack Detection

*For any* distributed brute force attack pattern across multiple IPs, the system SHALL detect the pattern, send real-time alerts when thresholds are exceeded, and log comprehensive metadata.

**Validates: Requirements 5.2, 5.7**

### Property 11: Query Optimization and Caching

*For any* database query with relationships, the system SHALL implement eager loading to reduce query count, cache expensive operation results, and optimize slow queries identified through monitoring.

**Validates: Requirements 7.3, 7.6, 7.7**

### Property 12: Query Performance Monitoring

*For any* database query execution, the system SHALL monitor and log performance metrics including execution time, memory usage, and rows examined.

**Validates: Requirements 7.4**

### Property 13: Image Processing and Optimization

*For any* uploaded image, the system SHALL automatically compress to reduce file size, generate multiple sizes for responsive display, convert to WebP format with fallback support, and maintain original as backup while serving optimized versions.

**Validates: Requirements 8.1, 8.2, 8.3, 8.7**

### Property 14: Image Batch Processing

*For any* batch of existing images, the system SHALL optimize them through batch processing while maintaining data integrity.

**Validates: Requirements 8.5**

### Property 15: Cache Management and TTL

*For any* frequently accessed data (kitab metadata, search results, user sessions), the system SHALL cache the data with appropriate TTL values based on data type and implement proper invalidation when underlying data changes.

**Validates: Requirements 9.1, 9.2, 9.3, 9.4**

### Property 16: Cache Metrics and Monitoring

*For any* cache operation, the system SHALL collect hit/miss metrics and provide monitoring capabilities.

**Validates: Requirements 9.6**

### Property 17: CDN Asset Serving and Optimization

*For any* static asset request, the system SHALL serve through CDN with geographic optimization, implement automatic cache invalidation on updates, provide fallback to local serving when CDN is unavailable, and apply compression for faster transfer.

**Validates: Requirements 10.1, 10.2, 10.3, 10.4, 10.6**

### Property 18: CDN Performance and Versioning

*For any* asset update, the system SHALL implement versioning for cache busting, collect CDN performance metrics, and provide monitoring capabilities.

**Validates: Requirements 10.5, 10.7**

### Property 19: API Response Optimization

*For any* API request, the system SHALL implement pagination with configurable page sizes, provide field selection to return only requested data, compress responses, and set appropriate cache headers for cacheable responses.

**Validates: Requirements 12.1, 12.2, 12.3, 12.4**

### Property 20: API Performance and Batch Operations

*For any* API response, the system SHALL monitor response times with optimization alerts, support batch endpoints to reduce multiple requests, optimize JSON structure for minimal payload size, and provide performance metrics.

**Validates: Requirements 12.5, 12.6, 12.7**

## Error Handling

### Security Error Handling

The system implements comprehensive error handling for security components:

#### 1. Rate Limiting Errors
```php
class RateLimitExceededException extends Exception
{
    public function __construct(string $key, int $retryAfter)
    {
        $this->retryAfter = $retryAfter;
        parent::__construct("Rate limit exceeded for key: {$key}");
    }
    
    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'error' => 'Rate limit exceeded',
            'retry_after' => $this->retryAfter,
        ], 429)->header('Retry-After', $this->retryAfter);
    }
}
```

#### 2. IP Blocking Errors
```php
class IPBlockedException extends Exception
{
    public function render(Request $request): JsonResponse
    {
        // Log the blocked attempt
        SecurityEvent::create([
            'event_type' => 'blocked_ip_attempt',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'description' => 'Blocked IP attempted access',
        ]);
        
        return response()->json([
            'error' => 'Access denied',
        ], 403);
    }
}
```

#### 3. Password Validation Errors
```php
class PasswordValidationException extends ValidationException
{
    public function __construct(array $errors)
    {
        parent::__construct(validator([], []));
        $this->validator->errors()->merge($errors);
    }
    
    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'error' => 'Password validation failed',
            'errors' => $this->validator->errors(),
            'strength_feedback' => $this->getStrengthFeedback(),
        ], 422);
    }
}
```

#### 4. Session Management Errors
```php
class SessionExpiredException extends Exception
{
    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'error' => 'Session expired',
            'redirect' => route('login'),
        ], 401);
    }
}
```

### Performance Error Handling

#### 1. Cache Failures
```php
class CacheFailureHandler
{
    public function handleCacheFailure(Exception $e, string $key, Closure $fallback)
    {
        // Log cache failure
        Log::warning('Cache failure', [
            'key' => $key,
            'error' => $e->getMessage(),
        ]);
        
        // Execute fallback
        return $fallback();
    }
}
```

#### 2. CDN Failures
```php
class CDNFailureHandler
{
    public function handleCDNFailure(string $asset): string
    {
        // Log CDN failure
        Log::warning('CDN failure for asset', ['asset' => $asset]);
        
        // Return local asset URL
        return asset($asset);
    }
}
```

#### 3. Database Performance Issues
```php
class QueryPerformanceHandler
{
    public function handleSlowQuery(string $sql, float $time): void
    {
        if ($time > config('database.slow_query_threshold', 1.0)) {
            // Log slow query
            QueryPerformance::create([
                'query_hash' => md5($sql),
                'query_sql' => $sql,
                'execution_time' => $time,
                'memory_usage' => memory_get_usage(),
            ]);
            
            // Send alert if critical
            if ($time > config('database.critical_query_threshold', 5.0)) {
                $this->sendSlowQueryAlert($sql, $time);
            }
        }
    }
}
```

### Graceful Degradation

The system implements graceful degradation when components fail:

#### 1. Redis Unavailable
- Rate limiting falls back to in-memory storage
- Session storage falls back to database
- Cache operations return uncached results

#### 2. CDN Unavailable
- Assets served from local storage
- Image optimization continues locally
- Performance monitoring continues

#### 3. Background Jobs Failing
- Critical operations execute synchronously
- Non-critical operations are retried
- Alerts sent for persistent failures

## Testing Strategy

### Dual Testing Approach

The testing strategy combines property-based testing for universal behaviors with unit tests for specific scenarios and integration tests for system components.

#### Property-Based Testing

**Framework**: PHPUnit with Eris (PHP property-based testing library)

**Configuration**: Minimum 100 iterations per property test

**Property Test Implementation**:

```php
class SecurityPropertiesTest extends TestCase
{
    use PropertyTesting;
    
    /**
     * Feature: security-performance-enhancement, Property 1: Rate Limit Enforcement
     */
    public function testRateLimitEnforcement()
    {
        $this->forAll(
            Generator\choose(1, 1000), // max attempts
            Generator\choose(1, 3600), // time window
            Generator\elements(['api/kitabs', 'api/users', 'api/search']), // endpoints
            Generator\elements(['admin', 'user', 'anonymous']) // user types
        )->then(function ($maxAttempts, $timeWindow, $endpoint, $userType) {
            // Setup rate limit configuration
            $this->configureRateLimit($endpoint, $userType, $maxAttempts, $timeWindow);
            
            // Make requests up to limit
            for ($i = 0; $i < $maxAttempts; $i++) {
                $response = $this->makeRequest($endpoint, $userType);
                $this->assertNotEquals(429, $response->getStatusCode());
            }
            
            // Next request should be rate limited
            $response = $this->makeRequest($endpoint, $userType);
            $this->assertEquals(429, $response->getStatusCode());
            $this->assertArrayHasKey('Retry-After', $response->headers->all());
        });
    }
    
    /**
     * Feature: security-performance-enhancement, Property 5: Password Strength Validation
     */
    public function testPasswordStrengthValidation()
    {
        $this->forAll(
            Generator\string(), // password
            Generator\elements(['user@example.com', 'john.doe', 'admin123']), // personal info
        )->then(function ($password, $personalInfo) {
            $validator = app(PasswordValidator::class);
            $user = factory(User::class)->make(['email' => $personalInfo]);
            
            $result = $validator->validate($password, $user);
            
            // Check length requirement
            if (strlen($password) < 8) {
                $this->assertFalse($result->isValid());
                $this->assertContains('minimum 8 characters', $result->getErrors());
            }
            
            // Check character composition
            if (!preg_match('/[A-Z]/', $password) || 
                !preg_match('/[a-z]/', $password) || 
                !preg_match('/[0-9]/', $password) || 
                !preg_match('/[^A-Za-z0-9]/', $password)) {
                $this->assertFalse($result->isValid());
            }
            
            // Check personal information
            if (stripos($password, $personalInfo) !== false) {
                $this->assertFalse($result->isValid());
                $this->assertContains('personal information', $result->getErrors());
            }
        });
    }
}
```

#### Unit Testing

**Focus Areas**:
- Specific security scenarios and edge cases
- Error handling and exception cases
- Integration points with existing Al-Kutub system
- Dashboard and UI functionality

```php
class SecurityMiddlewareTest extends TestCase
{
    public function testIPBlockingMiddleware()
    {
        // Test specific blocked IP scenario
        $blockedIP = '192.168.1.100';
        BlockedIP::create([
            'ip_address' => $blockedIP,
            'reason' => 'Multiple failed login attempts',
            'blocked_at' => now(),
            'expires_at' => now()->addHours(24),
        ]);
        
        $request = Request::create('/api/kitabs', 'GET');
        $request->server->set('REMOTE_ADDR', $blockedIP);
        
        $middleware = new IPBlockerMiddleware();
        
        $this->expectException(IPBlockedException::class);
        $middleware->handle($request, function () {
            return response('OK');
        });
    }
    
    public function testPasswordHistoryPrevention()
    {
        $user = factory(User::class)->create();
        
        // Create password history
        $oldPasswords = ['OldPass123!', 'AnotherOld456@', 'ThirdOld789#'];
        foreach ($oldPasswords as $oldPassword) {
            $user->passwordHistories()->create([
                'password_hash' => Hash::make($oldPassword),
            ]);
        }
        
        $validator = app(PasswordValidator::class);
        
        // Try to reuse old password
        $result = $validator->validate('OldPass123!', $user);
        $this->assertFalse($result->isValid());
        $this->assertContains('recently used', $result->getErrors());
        
        // New password should work
        $result = $validator->validate('NewPassword123!', $user);
        $this->assertTrue($result->isValid());
    }
}
```

#### Integration Testing

**Focus Areas**:
- Dashboard functionality and data visualization
- CDN integration and fallback mechanisms
- Database optimization and performance monitoring
- Background job processing and error handling

```php
class SecurityDashboardIntegrationTest extends TestCase
{
    public function testSecurityDashboardDisplaysMetrics()
    {
        // Create test data
        factory(SecurityEvent::class, 10)->create([
            'event_type' => 'failed_login',
            'created_at' => now()->subHours(2),
        ]);
        
        factory(BlockedIP::class, 5)->create([
            'blocked_at' => now()->subHour(),
        ]);
        
        // Visit dashboard
        $response = $this->actingAs($this->adminUser())
                         ->get('/admin/security-dashboard');
        
        $response->assertStatus(200);
        $response->assertSee('Security Events');
        $response->assertSee('Blocked IPs');
        $response->assertSee('Failed Logins');
    }
    
    public function testCDNFallbackMechanism()
    {
        // Mock CDN failure
        Http::fake([
            'cdn.alkutub.com/*' => Http::response('', 503),
        ]);
        
        $cdnHandler = app(CDNHandler::class);
        $assetUrl = $cdnHandler->getAssetUrl('css/app.css');
        
        // Should fallback to local URL
        $this->assertStringContains(config('app.url'), $assetUrl);
        $this->assertStringNotContains('cdn.alkutub.com', $assetUrl);
    }
}
```

### Performance Testing

**Load Testing**: Using Laravel Dusk and custom performance tests to validate:
- Rate limiting under high load
- Cache performance and hit rates
- Database query optimization effectiveness
- CDN integration performance

**Benchmarking**: Establish baseline metrics for:
- API response times (target: <200ms for 95th percentile)
- Database query performance (target: <100ms average)
- Cache hit rates (target: >80% for frequently accessed data)
- Image optimization processing time (target: <5s for batch operations)

### Continuous Integration

**Automated Testing Pipeline**:
1. Unit tests (fast feedback)
2. Property-based tests (comprehensive coverage)
3. Integration tests (system behavior)
4. Performance benchmarks (regression detection)
5. Security scanning (vulnerability detection)

**Test Data Management**:
- Factories for generating test data
- Database seeding for consistent test environments
- Cleanup procedures for test isolation