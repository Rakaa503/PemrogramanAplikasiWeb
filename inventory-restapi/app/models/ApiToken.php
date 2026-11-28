<?php

declare(strict_types=1);

final class ApiToken
{
    public function __construct(
        private readonly PDO $db
    ) {}

    public function create(
        int $userId,
        string $name,
        array $scopes,
        ?string $expiresAt = null
    ): array {
        $plainToken = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $plainToken);

        $stmt = $this->db->prepare(
            'INSERT INTO api_tokens
                (user_id, token_name, token_hash, scopes, expires_at)
             VALUES
                (:user_id, :token_name, :token_hash, :scopes, :expires_at)'
        );

        $stmt->execute([
            'user_id' => $userId,
            'token_name' => $name,
            'token_hash' => $tokenHash,
            'scopes' => json_encode(
                array_values(array_unique($scopes)),
                JSON_THROW_ON_ERROR
            ),
            'expires_at' => $expiresAt,
        ]);

        return [
            'id' => (int) $this->db->lastInsertId(),
            'token' => $plainToken,
            'name' => $name,
            'scopes' => $scopes,
            'expires_at' => $expiresAt,
        ];
    }

    public function findValidToken(string $plainToken): ?array
    {
        $tokenHash = hash('sha256', $plainToken);

        $stmt = $this->db->prepare(
            'SELECT
                id,
                user_id,
                token_name,
                scopes,
                expires_at,
                revoked_at
             FROM api_tokens
             WHERE token_hash = :token_hash
             LIMIT 1'
        );

        $stmt->execute(['token_hash' => $tokenHash]);

        $token = $stmt->fetch();

        if (!$token) {
            return null;
        }

        if ($token['revoked_at'] !== null) {
            return null;
        }

        if (
            $token['expires_at'] !== null &&
            strtotime($token['expires_at']) <= time()
        ) {
            return null;
        }

        $token['scopes'] = json_decode(
            $token['scopes'],
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        return $token;
    }

    public function markUsed(int $tokenId): void
    {
        $stmt = $this->db->prepare(
            'UPDATE api_tokens
             SET last_used_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );

        $stmt->execute(['id' => $tokenId]);
    }

    public function revoke(int $tokenId): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE api_tokens
             SET revoked_at = CURRENT_TIMESTAMP
             WHERE id = :id
               AND revoked_at IS NULL'
        );

        $stmt->execute(['id' => $tokenId]);

        return $stmt->rowCount() > 0;
    }
}
