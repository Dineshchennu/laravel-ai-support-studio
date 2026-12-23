# AI Customer Support & Ticket Triage Studio

An AI-powered customer support assistant and asynchronous ticket triage backend built with **Laravel 13**, **PHP 8.5**, **Laravel AI SDK**, **PostgreSQL 18**, **pgvector**, **Redis**, and **Docker**.

## Key Features

- **Agentic Support Assistant (`SupportAgent`):** Autonomously decides when to query live database records or search company documentation before answering customer questions.
- **Database Tool Calling (`LookupOrder`):** Executes real Eloquent queries against the PostgreSQL `orders` table to fetch live order statuses, totals, and tracking numbers without LLM hallucinations.
- **Native `pgvector` RAG Pipeline (`SearchPolicies`):** Generates 768-dimensional text embeddings and uses PostgreSQL-native HNSW approximate-nearest-neighbor search over store policies (returns, shipping, warranty) to ground AI answers in company rules.
- **Persistent Conversation Memory:** Uses `RemembersConversations` to store and reload multi-turn chat history in PostgreSQL (`agent_conversations`).
- **Async Ticket Triage Queue (`TicketClassifier`):** Accepts incoming tickets via REST API (`202 Accepted`), dispatches background jobs to **Redis** (`TriageTicketJob` with automatic retries and backoff), and enforces **Structured JSON Outputs** to classify category, priority, sentiment, and summary.
- **Split-Screen Demo Dashboard:** Interactive UI at `/` to test multi-turn agent chat and watch Redis workers classify queued tickets in real time.

## Tech Stack

- **Backend:** PHP 8.5, Laravel 13, Laravel AI SDK
- **AI & Embeddings:** Google Gemini API (`gemini-3.5-flash-lite` & Gemini Embeddings)
- **Database & Vector Search:** PostgreSQL 18 with `pgvector`, Redis
- **Containerization:** Docker (Laravel Sail)

## Quick Start (Docker)

1. **Clone the repository and copy the environment file:**
   ```bash
   git clone https://github.com/Dineshchennu/laravel-ai-support-studio.git
   cd laravel-ai-support-studio
   cp .env.example .env
   ```

2. **Add your Gemini API key and PostgreSQL settings in `.env`:**
   ```env
   GEMINI_API_KEY=your_gemini_api_key_here
   APP_PORT=8080
   DB_CONNECTION=pgsql
   DB_HOST=pgsql
   DB_PORT=5432
   DB_DATABASE=laravel
   DB_USERNAME=sail
   DB_PASSWORD=password
   QUEUE_CONNECTION=redis
   ```

3. **Start Docker containers, install dependencies, and run migrations:**
   ```bash
   ./vendor/bin/sail up -d
   ./vendor/bin/sail composer install
   ./vendor/bin/sail artisan key:generate
   ./vendor/bin/sail artisan migrate
   ```

4. **Seed sample orders and a demo user:**
   ```bash
   ./vendor/bin/sail artisan tinker --execute="
   App\Models\User::firstOrCreate(['email' => 'rahul@example.com'], ['name' => 'Rahul', 'password' => bcrypt('password')]);
   App\Models\Order::firstOrCreate(['order_number' => 'ORD-1001'], ['customer_email' => 'rahul@example.com', 'status' => 'shipped', 'total' => 1499.00, 'tracking_number' => 'BLUEDART-98765']);
   App\Models\Order::firstOrCreate(['order_number' => 'ORD-1002'], ['customer_email' => 'rahul@example.com', 'status' => 'refunded', 'total' => 799.00, 'tracking_number' => null]);
   "
   ```

5. **Start the Redis queue worker (in a separate terminal):**
   ```bash
   ./vendor/bin/sail artisan queue:work --timeout=120
   ```

6. **Open the Demo UI:**
   Visit `http://localhost:8080` in your browser.

## API Endpoints

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `POST` | `/api/support/ask` | Send a question (and optional `conversation_id`) to the agentic support assistant |
| `GET` | `/api/tickets` | List recent support tickets and their triage status |
| `POST` | `/api/tickets` | Queue a new support ticket for background AI classification (`202 Accepted`) |
| `GET` | `/api/tickets/{id}` | Retrieve a single ticket and its structured AI classification |

## Project Structure (`app/Ai`)

```text
app/Ai/
├── Agents/
│   ├── SupportAgent.php       # Conversational agent with tools & memory
│   └── TicketClassifier.php   # Structured JSON output agent for ticket triage
└── Tools/
    ├── LookupOrder.php        # Eloquent database tool for live order tracking
    └── SearchPolicies.php     # Native pgvector HNSW similarity RAG tool
```

## PostgreSQL 18 & Native `pgvector` HNSW Search

The Docker setup uses the `pgvector/pgvector:pg18` image. The `policy_documents` migration enables the `vector` PostgreSQL extension and stores each policy embedding as a 768-dimensional vector:

```php
$table->vector('embedding', dimensions: 768)->index();
```

The `vector()->index()` column definition creates an HNSW index for fast approximate nearest-neighbor queries. `SearchPolicies` uses Laravel's native `whereVectorSimilarTo()` query builder method, sending vector similarity search to PostgreSQL instead of loading policy records and calculating cosine similarity in PHP.

The search returns the closest policy documents above the configured similarity threshold (`0.45`) and limits the agent context to the top two matches.