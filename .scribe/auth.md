# Authenticating requests

To authenticate requests, include an **`Authorization`** header with the value **`"Bearer {ACCESS_TOKEN}"`**.

All authenticated endpoints are marked with a `requires authentication` badge in the documentation below.

Récupérez un jeton avec <code>POST /api/login</code> ou <code>POST /api/register</code> (champ <code>access_token</code>), puis envoyez-le dans le header <code>Authorization: Bearer {ACCESS_TOKEN}</code>.
