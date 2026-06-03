<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class StudentsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('students');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
    }

    public function validationDefault(Validator $validator): Validator
    {
        // NAME validation
        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name', 'Please enter the student name')
            ->minLength('name', 2, 'Name must be at least 2 characters long');

        // EMAIL validation
        $validator
            ->email('email', false, 'Please enter a valid email address')
            ->requirePresence('email', 'create')
            ->notEmptyString('email', 'Email address is required')
            ->add('email', 'unique', [
                'rule' => 'validateUnique',
                'provider' => 'table',
                'message' => 'This email is already registered'
            ]);

        // PHONE validation
        $validator
            ->scalar('phone')
            ->maxLength('phone', 20, 'Phone number is too long')
            ->allowEmptyString('phone')
            ->add('phone', 'numeric', [
                'rule' => 'numeric',
                'message' => 'Phone must contain only numbers'
            ]);

        return $validator;
    }
}
