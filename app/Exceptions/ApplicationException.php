<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Порушення бізнес-правила під час подання чи скасування заявки
 * (немає місць, подія вже почалася тощо). Повідомлення показується користувачу.
 */
class ApplicationException extends RuntimeException {}
