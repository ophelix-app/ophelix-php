<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum ActSearchField: string
{
    case ShortLabel = 'short_label';
    case Label = 'label';
    case GeneralConditions = 'general_conditions';
    case ExcludingNotes = 'excluding_notes';
    case ComprisingNotes = 'comprising_notes';
    case WithOrWithoutNotes = 'with_or_without_notes';
    case DefinitionNotes = 'definition_notes';
    case ExampleNotes = 'example_notes';
    case CodeAlsoNotes = 'code_also_notes';
    case ImplicitModifierNotes = 'implicit_modifier_notes';
    case IncludingNotes = 'including_notes';
    case UnstructuredNotes = 'unstructured_notes';
    case Notes = 'notes';
}
