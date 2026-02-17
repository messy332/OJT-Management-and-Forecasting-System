# Design Document

## Overview

The AI-Powered Smart Attendance & Analytics System will be implemented as a modular extension to the existing Laravel OJT management platform. The design follows a service-oriented architecture with clear separation between AI processing, data access, and presentation layers. The system will integrate with external AI providers (OpenAI GPT-4 or Anthropic Claude) while maintaining data privacy and ensuring graceful degradation when AI services are unavailable.

## Architecture

### High-Level Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                     Presentation Layer                       │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │   Dashboard  │  │  AI Chat UI  │  │   Reports    │      │
│  │   Widgets    │  │   Component  │  │   Generator  │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
└─────────────────────────────────────────────────────────────┘
                            │
┌─────────────────────────────────────────────────────────────┐
│                     Controller Layer                         │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │   AI Insights│  │  AI Assistant│  │  AI Reports  │      │
│  │  Controller  │  │  Controller  │  │  Controller  │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
└─────────────────────────────────────────────────────────────┘
                            │
┌─────────────────────────────────────────────────────────────┐
│                      Service Layer                           │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │  AI Service  │  │   Analytics  │  │   Anomaly    │      │
│  │   (OpenAI/   │  │   Service    │  │   Detector   │      │
│  │   Claude)    │  │              │  │   Service    │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │  Prediction  │  │    Report    │  │  Recommenda- │      │
│  │   Engine     │  │   Generator  │  │  tion Engine │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
└─────────────────────────────────────────────────────────────┘
                            │
┌─────────────────────────────────────────────────────────────┐
│                       Data Layer                             │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │ DailyTime    │  │  AI Insights │  │  AI Conver-  │      │
│  │ Record Model │  │    Model     │  │  sation Model│      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
│  ┌──────────────┐  ┌──────────────┐                         │
│  │  AI Anomaly  │  │  AI Usage    │                         │
│  │    Model     │  │  Log Model   │                         │
│  └──────────────┘  └──────────────┘                         │
└─────────────────────────────────────────────────────────────┘
                            │
┌─────────────────────────────────────────────────────────────┐
│                    External Services                         │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │   OpenAI     │  │   Anthropic  │  │    Cache     │      │
│  │   API        │  │   Claude API │  │   (Redis)    │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
└─────────────────────────────────────────────────────────────┘
```

### Component Interaction Flow

1. **User Request** → Controller receives request
2. **Controller** → Calls appropriate Service
3. **Service** → Fetches data from Models
4. **Service** → Anonymizes sensitive data
5. **Service** → Calls AI_Service with prepared prompt
6. **AI_Service** → Makes API request to OpenAI/Claude
7. **AI_Service** → Caches response in Redis
8. **Service** → Processes AI response
9. **Service** → Stores insights/results in database
10. **Controller** → Returns formatted response to view

## Components and Interfaces

### 1. AI Service (Core Integration)

**Location:** `app/Services/AIService.php`

**Responsibilities:**
- Manage connections to AI providers
- Handle API authentication
- Implement retry logic and rate limiting
- Cache responses
- Log all interactions

**Key Methods:**
```php
interface AIServiceInterface
{
    public function chat(string $prompt, array $context = []): AIResponse;
    public function analyzeData(array $data, string $analysisType): AIResponse;
    public function generateReport(array $data, string $template): string;
    public function isAvailable(): bool;
    public function getCostEstimate(): float;
}
```

**Configuration:**
```php
// config/ai.php
return [
    'provider' => env('AI_PROVIDER', 'openai'), // 'openai' or 'anthropic'
    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4-turbo-preview'),
        'max_tokens' => 2000,
        'temperature' => 0.7,
    ],
    'anthropic' => [
        'api_key' => env('ANTHROPIC_API_KEY'),
        'model' => env('ANTHROPIC_MODEL', 'claude-3-sonnet-20240229'),
        'max_tokens' => 2000,
    ],
    'rate_limit' => [
        'requests_per_minute' => 60,
        'requests_per_day' => 1000,
    ],
    'cache_ttl' => 3600, // 1 hour
    'retry_attempts' => 3,
    'retry_delay' => 1000, // milliseconds
];
```

### 2. Analytics Service

**Location:** `app/Services/AttendanceAnalyticsService.php`

**Responsibilities:**
- Aggregate attendance data
- Calculate statistics
- Prepare data for AI analysis
- Generate insights

**Key Methods:**
```php
class AttendanceAnalyticsService
{
    public function getAttendanceStats(int $studentId, Carbon $startDate, Carbon $endDate): array;
    public function generateInsights(int $studentId = null): Collection;
    public function getOverallTrends(string $period = '30days'): array;
    public function compareStudents(array $studentIds): array;
    public function getAttendanceRate(int $studentId, string $period): float;
}
```

### 3. Anomaly Detector Service

**Location:** `app/Services/AnomalyDetectorService.php`

**Responsibilities:**
- Detect unusual patterns
- Calculate statistical deviations
- Generate alerts
- Track anomaly resolution

**Key Methods:**
```php
class AnomalyDetectorService
{
    public function detectAnomalies(int $studentId): Collection;
    public function checkForNewAnomalies(): void;
    public function markAsAcknowledged(int $anomalyId, int $userId): bool;
    public function getActiveAnomalies(int $supervisorId = null): Collection;
    public function calculateDeviation(int $studentId, array $recentData): float;
}
```

### 4. Prediction Engine Service

**Location:** `app/Services/PredictionEngineService.php`

**Responsibilities:**
- Forecast attendance trends
- Calculate confidence levels
- Track prediction accuracy
- Update predictions daily

**Key Methods:**
```php
class PredictionEngineService
{
    public function predictAttendance(int $studentId, int $days = 7): array;
    public function getPredictionAccuracy(): float;
    public function updatePredictions(): void;
    public function getConfidenceLevel(array $historicalData): string;
}
```

### 5. AI Assistant Service

**Location:** `app/Services/AIAssistantService.php`

**Responsibilities:**
- Process natural language queries
- Enforce permission boundaries
- Format responses
- Maintain conversation context

**Key Methods:**
```php
class AIAssistantService
{
    public function ask(string $question, User $user): AIAssistantResponse;
    public function getConversationHistory(int $userId, int $limit = 10): Collection;
    public function clearConversation(int $userId): bool;
    private function buildContext(User $user): array;
    private function enforcePermissions(User $user, array $data): array;
}
```

### 6. Report Generator Service

**Location:** `app/Services/AIReportGeneratorService.php`

**Responsibilities:**
- Generate narrative reports
- Format for PDF/text output
- Include visualizations
- Apply templates

**Key Methods:**
```php
class AIReportGeneratorService
{
    public function generateStudentReport(int $studentId, Carbon $startDate, Carbon $endDate): Report;
    public function generateSupervisorReport(int $supervisorId, string $period): Report;
    public function generateOfficeReport(int $officeId, string $period): Report;
    public function exportToPDF(Report $report): string;
    public function exportToText(Report $report): string;
}
```

## Data Models

### AI Insight Model

**Table:** `ai_insights`

```php
Schema::create('ai_insights', function (Blueprint $table) {
    $table->id();
    $table->string('type'); // 'pattern', 'trend', 'recommendation'
    $table->string('severity'); // 'info', 'warning', 'critical'
    $table->foreignId('student_id')->nullable()->constrained('users');
    $table->foreignId('office_id')->nullable()->constrained('offices');
    $table->text('insight');
    $table->json('metadata')->nullable();
    $table->timestamp('valid_until')->nullable();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    
    $table->index(['type', 'severity']);
    $table->index(['student_id', 'created_at']);
});
```

### AI Anomaly Model

**Table:** `ai_anomalies`

```php
Schema::create('ai_anomalies', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained('users');
    $table->string('anomaly_type'); // 'absence_spike', 'late_pattern', 'hours_drop'
    $table->text('description');
    $table->float('deviation_score');
    $table->json('affected_dates');
    $table->string('status')->default('active'); // 'active', 'acknowledged', 'resolved'
    $table->foreignId('acknowledged_by')->nullable()->constrained('users');
    $table->timestamp('acknowledged_at')->nullable();
    $table->text('resolution_notes')->nullable();
    $table->timestamps();
    
    $table->index(['student_id', 'status']);
    $table->index('created_at');
});
```

### AI Conversation Model

**Table:** `ai_conversations`

```php
Schema::create('ai_conversations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users');
    $table->text('question');
    $table->text('response');
    $table->json('context')->nullable();
    $table->integer('response_time_ms');
    $table->boolean('was_helpful')->nullable();
    $table->text('feedback')->nullable();
    $table->timestamps();
    $table->softDeletes(); // For 90-day retention policy
    
    $table->index(['user_id', 'created_at']);
});
```

### AI Usage Log Model

**Table:** `ai_usage_logs`

```php
Schema::create('ai_usage_logs', function (Blueprint $table) {
    $table->id();
    $table->string('service_type'); // 'insights', 'assistant', 'report', 'prediction'
    $table->foreignId('user_id')->nullable()->constrained('users');
    $table->string('provider'); // 'openai', 'anthropic'
    $table->string('model');
    $table->integer('tokens_used');
    $table->decimal('estimated_cost', 10, 6);
    $table->integer('response_time_ms');
    $table->boolean('success');
    $table->text('error_message')->nullable();
    $table->timestamps();
    
    $table->index('created_at');
    $table->index(['service_type', 'created_at']);
});
```

### AI Prediction Model

**Table:** `ai_predictions`

```php
Schema::create('ai_predictions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->nullable()->constrained('users');
    $table->date('prediction_date');
    $table->string('prediction_type'); // 'attendance_rate', 'status', 'hours'
    $table->json('predicted_value');
    $table->string('confidence_level'); // 'high', 'medium', 'low'
    $table->json('actual_value')->nullable();
    $table->float('accuracy_score')->nullable();
    $table->timestamps();
    
    $table->index(['student_id', 'prediction_date']);
    $table->index('prediction_date');
});
```

## Error Handling

### AI Service Errors

1. **API Connection Failures**
   - Retry with exponential backoff (1s, 2s, 4s)
   - Fall back to cached responses if available
   - Log error and notify admin if all retries fail

2. **Rate Limit Exceeded**
   - Queue requests for later processing
   - Display cached insights
   - Show user-friendly message about temporary unavailability

3. **Invalid API Response**
   - Log full response for debugging
   - Return generic fallback response
   - Increment error counter for monitoring

4. **Timeout**
   - Cancel request after 10 seconds
   - Return cached data if available
   - Log timeout for performance monitoring

### Data Privacy Errors

1. **PII Detection**
   - Scan prompts for email addresses, phone numbers, names
   - Automatically redact before sending to AI
   - Log redaction events

2. **Permission Violations**
   - Validate user permissions before data access
   - Return error if user attempts unauthorized query
   - Log security events

## Testing Strategy

### Unit Tests

1. **AI Service Tests**
   - Mock API responses
   - Test retry logic
   - Verify rate limiting
   - Test caching behavior

2. **Analytics Service Tests**
   - Test statistical calculations
   - Verify data aggregation
   - Test edge cases (no data, single record)

3. **Anomaly Detector Tests**
   - Test deviation calculations
   - Verify anomaly classification
   - Test notification triggers

### Integration Tests

1. **End-to-End AI Flow**
   - Test complete request/response cycle
   - Verify data anonymization
   - Test permission enforcement

2. **Database Integration**
   - Test model relationships
   - Verify data persistence
   - Test soft deletes and retention

### Performance Tests

1. **Load Testing**
   - Simulate 100 concurrent AI requests
   - Measure response times
   - Test cache effectiveness

2. **Cost Monitoring**
   - Track token usage
   - Verify cost calculations
   - Test budget alerts

## Security Considerations

### Data Anonymization

Before sending data to AI providers:
1. Replace student names with "Student_{id}"
2. Remove email addresses
3. Remove phone numbers
4. Replace office names with "Office_{id}"
5. Keep only necessary temporal and numerical data

### API Key Management

1. Store keys in `.env` file (never in code)
2. Use Laravel's encryption for sensitive config
3. Rotate keys quarterly
4. Monitor for unauthorized usage

### Access Control

1. Enforce role-based permissions on all AI features
2. Students can only query their own data
3. Supervisors can only access assigned students
4. Admins have full access with audit logging

## Performance Optimization

### Caching Strategy

1. **Insight Caching**
   - Cache generated insights for 1 hour
   - Invalidate on new attendance data
   - Use Redis for fast access

2. **Prediction Caching**
   - Cache predictions for 24 hours
   - Update daily via scheduled job
   - Store in database for historical tracking

3. **Response Caching**
   - Cache common AI assistant queries
   - Use query fingerprinting
   - TTL of 30 minutes

### Async Processing

1. **Background Jobs**
   - Generate insights via queue
   - Process anomaly detection hourly
   - Update predictions daily at midnight

2. **Job Classes**
   - `GenerateAttendanceInsightsJob`
   - `DetectAnomaliesJob`
   - `UpdatePredictionsJob`
   - `CleanupOldConversationsJob`

## Deployment Considerations

### Environment Variables

```env
# AI Configuration
AI_PROVIDER=openai
OPENAI_API_KEY=sk-...
OPENAI_MODEL=gpt-4-turbo-preview
ANTHROPIC_API_KEY=sk-ant-...
ANTHROPIC_MODEL=claude-3-sonnet-20240229

# Feature Flags
AI_INSIGHTS_ENABLED=true
AI_ASSISTANT_ENABLED=true
AI_PREDICTIONS_ENABLED=true
AI_REPORTS_ENABLED=true

# Limits
AI_DAILY_REQUEST_LIMIT=1000
AI_COST_ALERT_THRESHOLD=50.00
AI_CACHE_TTL=3600
```

### Database Migrations

Run migrations in order:
1. `create_ai_insights_table`
2. `create_ai_anomalies_table`
3. `create_ai_conversations_table`
4. `create_ai_usage_logs_table`
5. `create_ai_predictions_table`

### Scheduled Tasks

Add to `app/Console/Kernel.php`:
```php
$schedule->job(new GenerateAttendanceInsightsJob)->daily();
$schedule->job(new DetectAnomaliesJob)->hourly();
$schedule->job(new UpdatePredictionsJob)->dailyAt('00:00');
$schedule->job(new CleanupOldConversationsJob)->weekly();
```

## Monitoring and Observability

### Metrics to Track

1. **Usage Metrics**
   - AI requests per day
   - Requests by service type
   - Unique users per day

2. **Performance Metrics**
   - Average response time
   - Cache hit rate
   - Error rate

3. **Cost Metrics**
   - Daily API costs
   - Cost per user
   - Cost by feature

4. **Quality Metrics**
   - User satisfaction ratings
   - Prediction accuracy
   - Anomaly detection precision

### Logging

Log levels:
- **INFO**: Successful AI requests, insights generated
- **WARNING**: Rate limits approaching, cache misses
- **ERROR**: API failures, permission violations
- **CRITICAL**: Service unavailable, budget exceeded

## Future Enhancements

1. **Multi-language Support** - Translate AI responses
2. **Voice Interface** - Voice-activated AI assistant
3. **Mobile App Integration** - Push notifications for anomalies
4. **Advanced ML Models** - Train custom models on historical data
5. **Integration with Task System** - AI-suggested task assignments
6. **Sentiment Analysis** - Analyze student feedback and requests
