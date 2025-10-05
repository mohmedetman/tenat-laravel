<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'Le champ doit être accepté.',
    'accepted_if' => 'Le champ doit être accepté lorsque :other est :value.',
    'active_url' => 'Le champ doit être une URL valide.',
    'after' => 'Le champ doit être une date postérieure à :date.',
    'after_or_equal' => 'Le champ doit être une date postérieure ou égale à :date.',
    'alpha' => 'Le champ ne doit contenir que des lettres.',
    'alpha_dash' => 'Le champ ne doit contenir que des lettres, des chiffres, des tirets et des underscores.',
    'alpha_num' => 'Le champ ne doit contenir que des lettres et des chiffres.',
    'array' => 'Le champ doit être un tableau.',
    'ascii' => 'Le champ ne doit contenir que des caractères alphanumériques et des symboles à un seul octet.',
    'before' => 'Le champ doit être une date antérieure à :date.',
    'before_or_equal' => 'Le champ doit être une date antérieure ou égale à :date.',
    'between' => [
        'array' => 'Le champ doit contenir entre :min et :max éléments.',
        'file' => 'Le champ doit être entre :min et :max kilo-octets.',
        'numeric' => 'Le champ doit être entre :min et :max.',
        'string' => 'Le champ doit être entre :min et :max caractères.',
    ],
    'not_exists' => 'n\'existe pas',
    'dosent exist' => 'n\'existe pas',
    'boolean' => 'Le champ doit être vrai ou faux.',
    'confirmed' => 'La confirmation du mot de passe ne correspond pas.',
    'current_password' => 'Le mot de passe est incorrect.',
    'date' => 'Le champ doit être une date valide.',
    'date_equals' => 'Le champ doit être une date égale à :date.',
    'date_format' => 'Le champ doit correspondre au format :format.',
    'decimal' => 'Le champ doit avoir :decimal décimales.',
    'declined' => 'Le champ doit être refusé.',
    'declined_if' => 'Le champ doit être refusé lorsque :other est :value.',
    'different' => 'Le champ et :other doivent être différents.',
    'digits' => 'Le champ doit être de :digits chiffres.',
    'digits_between' => 'Le champ doit être entre :min et :max chiffres.',
    'dimensions' => 'Le champ a des dimensions d\'image invalides.',
    'distinct' => 'Le champ a une valeur en double.',
    'doesnt_end_with' => 'Le champ ne doit pas se terminer par l\'un des éléments suivants : :values.',
    'doesnt_start_with' => 'Le champ ne doit pas commencer par l\'un des éléments suivants : :values.',
    'email' => 'Le champ doit être une adresse e-mail valide.',
    'ends_with' => 'Le champ doit se terminer par l\'un des éléments suivants : :values.',
    'enum' => 'La sélection :attribute est invalide.',
    'exists' => 'existe déjà.',
    'approved' => 'est approuvée.',
    'file' => 'Le champ doit être un fichier.',
    'filled' => 'Le champ doit avoir une valeur.',
    'gt' => [
        'array' => 'Le champ doit avoir plus de :value éléments.',
        'file' => 'Le champ doit être supérieur à :value kilo-octets.',
        'numeric' => 'Le champ doit être supérieur à :value.',
        'string' => 'Le champ doit être supérieur à :value caractères.',
    ],
    'gte' => [
        'array' => 'Le champ doit avoir :value éléments ou plus.',
        'file' => 'Le champ doit être supérieur ou égal à :value kilo-octets.',
        'numeric' => 'Le champ doit être supérieur ou égal à :value.',
        'string' => 'Le champ doit être supérieur ou égal à :value caractères.',
    ],
    'image' => 'Le champ doit être une image.',
    'in' => 'La sélection :attribute est invalide.',
    'in_array' => 'Le champ doit exister dans :other.',
    'integer' => 'Le champ doit être un entier.',
    'ip' => 'Le champ doit être une adresse IP valide.',
    'ipv4' => 'Le champ doit être une adresse IPv4 valide.',
    'ipv6' => 'Le champ doit être une adresse IPv6 valide.',
    'json' => 'Le champ doit être une chaîne JSON valide.',
    'lowercase' => 'Le champ doit être en minuscules.',
    'lt' => [
        'array' => 'Le champ doit avoir moins de :value éléments.',
        'file' => 'Le champ doit être inférieur à :value kilo-octets.',
        'numeric' => 'Le champ doit être inférieur à :value.',
        'string' => 'Le champ doit être inférieur à :value caractères.',
    ],
    'lte' => [
        'array' => 'Le champ ne doit pas avoir plus de :value éléments.',
        'file' => 'Le champ doit être inférieur ou égal à :value kilo-octets.',
        'numeric' => 'Le champ doit être inférieur ou égal à :value.',
        'string' => 'Le champ doit être inférieur ou égal à :value caractères.',
    ],
    'mac_address' => 'Le champ doit être une adresse MAC valide.',
    'max' => [
        'array' => 'Le champ ne doit pas avoir plus de :max éléments.',
        'file' => 'Le champ ne doit pas dépasser :max kilo-octets.',
        'numeric' => 'Le champ ne doit pas dépasser :max.',
        'string' => 'Le champ ne doit pas dépasser :max caractères.',
    ],
    'max_digits' => 'Le champ ne doit pas avoir plus de :max chiffres.',
    'mimes' => 'Le champ doit être un fichier de type : :values.',
    'mimetypes' => 'Le champ doit être un fichier de type : :values.',
    'min' => [
        'array' => 'Le champ doit avoir au moins :min éléments.',
        'file' => 'Le champ doit être d\'au moins :min kilo-octets.',
        'numeric' => 'Le champ doit être d\'au moins :min.',
        'string' => 'Le champ doit être d\'au moins :min caractères.',
    ],
    'min_digits' => 'Le champ doit avoir au moins :min chiffres.',
    'missing' => 'Le champ doit être manquant.',
    'missing_if' => 'Le champ doit être manquant lorsque :other est :value.',
    'missing_unless' => 'Le champ doit être manquant sauf si :other est :value.',
    'missing_with' => 'Le champ doit être manquant lorsque :values est présent.',
    'missing_with_all' => 'Le champ doit être manquant lorsque :values sont présents.',
    'multiple_of' => 'Le champ doit être un multiple de :value.',
    'not_in' => 'La sélection :attribute est invalide.',
    'not_regex' => 'Le format du champ est invalide.',
    'numeric' => 'Le champ doit être un nombre.',
    'password' => [
        'letters' => 'Le champ doit contenir au moins une lettre.',
        'mixed' => 'Le champ doit contenir au moins une lettre majuscule et une lettre minuscule.',
        'numbers' => 'Le champ doit contenir au moins un chiffre.',
        'symbols' => 'Le champ doit contenir au moins un symbole.',
        'uncompromised' => 'Le :attribute donné est apparu dans une fuite de données. Veuillez choisir un autre :attribute.',
    ],
    'present' => 'Le champ doit être présent.',
    'prohibited' => 'Le champ est interdit.',
    'prohibited_if' => 'Le champ est interdit lorsque :other est :value.',
    'prohibited_unless' => 'Le champ est interdit sauf si :other est dans :values.',
    'prohibits' => 'Le champ interdit la présence de :other.',
    'regex' => 'Le format du champ est invalide.',
    'required' => 'Le champ est obligatoire.',
    'required_array_keys' => 'Le champ doit contenir des entrées pour : :values.',
    'required_if' => 'Le champ est obligatoire lorsque :other est :value.',
    'required_if_accepted' => 'Le champ est obligatoire lorsque :other est accepté.',
    'required_unless' => 'Le champ est obligatoire sauf si :other est dans :values.',
    'required_with' => 'Le champ est obligatoire lorsque :values est présent.',
    'required_with_all' => 'Le champ est obligatoire lorsque :values sont présents.',
    'required_without' => 'Le champ est obligatoire lorsque :values n\'est pas présent.',
    'required_without_all' => 'Le champ est obligatoire lorsque aucun de :values n\'est présent.',
    'same' => 'Le champ doit correspondre à :other.',
    'size' => [
        'array' => 'Le champ doit contenir :size éléments.',
        'file' => 'Le champ doit être de :size kilo-octets.',
        'numeric' => 'Le champ doit être de :size.',
        'string' => 'Le champ doit être de :size caractères.',
    ],
    'starts_with' => 'Le champ doit commencer par l\'un des éléments suivants : :values.',
    'string' => 'Le champ doit être une chaîne de caractères.',
    'timezone' => 'Le champ doit être un fuseau horaire valide.',
    'unique' => 'a déjà été pris.',
    'uploaded' => 'Le téléchargement a échoué.',
    'uppercase' => 'Le champ doit être en majuscules.',
    'url' => 'Le champ doit être une URL valide.',
    'ulid' => 'Le champ doit être un ULID valide.',
    'uuid' => 'Le champ doit être un UUID valide.',
    'invalid' => 'Le champ est invalide.',
    'taken' => 'Le champ est déjà pris.',
    'wrong_credentials' => 'Identifiants incorrects.',
    'validation_errors' => 'Erreurs de validation.',
    'success' => 'Succès.',
    'error' => 'Erreur.',
    'not_found' => 'Non trouvé.',
    'not_exists' => 'n\'existe pas.',
    'project' => [
        'price' => 'est supérieur au prix du projet.',
        'completed' => 'la date de fin est dépassée.',
    ],
    'quantity' => [
        'bigger' => 'est supérieur à l\'existant qui est ',
    ],
    'wrong' => 'est incorrect.',
    'captcha' => 'est invalide.',
    'inactive' => 'est inactif.',
    'custom_distinct' => 'Le champ contient des éléments en double.',
    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'nom-attribut' => [
            'nom-regle' => 'message-personnalisé',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],
    'not_verified' => 'n\'est pas vérifié',
    'frozen' => 'le compte est gelé',
];
