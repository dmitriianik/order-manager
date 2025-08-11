<?php
namespace App\Domain\Exceptions;

class OutOfStockException extends \RuntimeException {
    public array $skus;
    public function __construct(array $skus) {
        parent::__construct('Out of stock for one or more SKUs.');
        $this->skus = array_values(array_unique(array_map('intval', $skus)));
    }
}
