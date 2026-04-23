<?php

namespace App\Http\Traits;

trait CreatedAt
{
    public function myCreatedAt()
    {
        return $this->created_at;
    }
}
?>