<?php

namespace Nodus\Packages\LivewireDatatables\Tests\Data;

class ConfirmUserTable extends UserTable
{
    protected function buttons()
    {
        $this->addButton('confirm-button', 'users.show', ['id' => ':id'])
            ->setConfirmation('custom.text', null, 'custom.confirm', null, 'success');
    }
}
