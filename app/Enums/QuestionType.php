<?php

namespace App\Enums;

enum QuestionType: string
{
    case ShortAnswer = 'short_answer';
    case MultipleChoice = 'multiple_choice';
}
