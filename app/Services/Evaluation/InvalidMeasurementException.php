<?php

namespace App\Services\Evaluation;

use DomainException;

/** Medida fora da faixa aceita (ou resultado fisiologicamente inviável). */
class InvalidMeasurementException extends DomainException {}
