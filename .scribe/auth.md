# Authenticating requests

To authenticate requests, include an **`Authorization`** header with the value **`"Bearer {YOUR_AUTH_TOKEN}"`**.

All authenticated endpoints are marked with a `requires authentication` badge in the documentation below.

Send your API token in the `Authorization` header as a Bearer token: `Authorization: Bearer <your-token>`. You can retrieve your token by calling the `POST /api/v1/login` endpoint.
