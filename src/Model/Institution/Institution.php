<?php

declare(strict_types=1);

namespace Tokei\Model\Institution;

use Tempest\Database\IsDatabaseModel;
use Tempest\Database\Table;
use Tempest\Validation\Rules\IsEmail;
use Tempest\Validation\Rules\IsNotEmptyString;
use Tempest\Validation\Rules\IsPhoneNumber;
use Tempest\Validation\Rules\MatchesRegEx;
use Tokei\Component\Access\CreatePermission;
use Tokei\Component\Access\DeletePermission;
use Tokei\Component\Access\UpdatePermission;
use Tokei\Extension\Validation\Rules\IsInstitutionType;
use Tokei\Model\IsLocated;
use Tokei\Model\Located;
use Tokei\Model\Routes;

#[
    Table(name: 'institution'),
    CreatePermission('can_create_institution'),
    UpdatePermission('can_update_institution'),
    DeletePermission('can_delete_institution'),
    Routes(
        '',
        '/list-institution',
        '/create-institution',
        '/update-institution/{id}',
        '/delete-institution/{id}',
        '/adm/events'
    )
]
final class Institution implements Located
{
    use IsDatabaseModel;
    use IsLocated;

    #[IsNotEmptyString]
    public string $name;

    #[IsNotEmptyString]
    public string $educator;

    #[IsEmail]
    public ?string $email;

    #[IsNotEmptyString] // TODO simples Regex für Telefonnummer.
    public ?string $phone;

    #[IsInstitutionType]
    public string $type;

    public int $created;

    public ?int $modified;

    public ?int $last_event;

    #[MatchesRegEx('/^[0-9]{5}$/u')] // current german postal code
    public string $postal_code;

    // TODO- Schulnummer.
    // Veranstaltungentypen.
}
