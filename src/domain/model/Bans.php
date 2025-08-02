<?php

class Ban
{
    private int $id;
    private string $reason;
    private string $fingerprint;
    private DateTime $createdate;
    private DateTime $expiresat;
    private string $ip;
    private int $userid;



    public function __construct(int $_id, string $_reason, string $_fingerprint, DateTime $_createdate, DateTime $_expiresat, string $_ip, int $_userid)
    {
        $this->id = $_id;
        $this->reason = $_reason;
        $this->fingerprint = $_fingerprint;
        $this->createdate = $_createdate;
        $this->expiresat = $_expiresat;
        $this->ip = $_ip;
        $this->userid = $_userid;
    }

    public static function buildFromArray(array $data): Ban
    {
        return new Ban($data['id'], $data['reason'], $data['fingerprint'], $data['createdate'], $data['expiresat'], $data['ip'], $data['userid']);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getReason(): string
    {
        return $this->reason;
    }

    public function setReason(string $reason): void
    {
        $this->reason = $reason;
    }
    public function getFingerprint(): String
    {
        return $this->fingerprint;
    }

    public function setFingerprint(string $fingerprint): void
    {
        $this->fingerprint = $fingerprint;
    }
    public function getCreatedate(): DateTime
    {
        return $this->createdate;
    }

    public function setCreatedate(DateTime $createdate): void
    {
        $this->createdate = $createdate;
    }
    public function getExpiresat(): DateTime
    {
        return $this->expiresat;
    }

    public function setExpiresat(DateTime $expiresat): void
    {
        $this->expiresat = $expiresat;
    }
    public function getIp(): string
    {
        return $this->ip;
    }

    public function setIp(int $ip): void
    {
        $this->ip = $ip;
    }
    public function getUserid(): int
    {
        return $this->userid;
    }

    public function setUserid(int $userid): void
    {
        $this->userid = $userid;
    }
}
