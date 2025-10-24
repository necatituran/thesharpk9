# Rate Limits and Concurrency Rules for Gemini 2.5 Flash

## 1. API Request Management

- **Single-Flight Requests:** All LLM API calls must be made sequentially. Parallel requests are strictly forbidden.
- **Inter-Call Delay:** A minimum delay of 1.5 seconds must be inserted between consecutive LLM API calls to prevent overwhelming the API and to manage token consumption.
- **Rate Limit Backoff:** In the event of a `429 Too Many Requests` error, implement an exponential backoff strategy:
  - First retry: 10 seconds delay.
  - Second retry: 20 seconds delay.
  - Third retry: 40 seconds delay.
  - After three failed retries, the operation must stop and report the failure.
