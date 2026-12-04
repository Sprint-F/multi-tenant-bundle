<?php

namespace SprintF\Bundle\MultiTenant\Resolver;

/**
 * Исключение, обозначающее, что параметр, по которому требовалось определение арендатора,
 * был не пустым, но арендатор не был найден.
 *
 * В строгом режиме работы резолвера это является исключительной ситуацией.
 */
class StrictResolveException extends \RuntimeException
{
}
