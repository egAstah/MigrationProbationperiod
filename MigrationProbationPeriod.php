<?php

namespace FCB\MigrationProbationPeriod\MigrationProbationPeriod;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

use \Bitrix\Crm\Service,
    \Bitrix\Crm\UserField;

\Bitrix\Main\Loader::includeModule("crm");

class MigrationProbationPeriod
{
    /**
     * @var string[]
     */
    public $ar_fields_str = [
        'UF_POSTE' => 'Должность нового сотрудника',
        'UF_RECOMEND_MEETING' => 'Рекомендации по проведению встречи и формированию обратной связи',
        'UF_RESULT_MEETING_1' => 'Результат первой встречи',
        'UF_RESULT_MEETING_2' => 'Результат первой встречи',
        'UF_RESULT_MEETING_3' => 'Результат второй встречи'
    ];

    /**
     * @var string[]
     */
    public $ar_fields_date = [
        'UF_DATE_START_WORK' => 'Дата начала испытательного срока',
        'UF_DATE_FIRST_MONTH' => 'Дата окончания первого месяца испытательного срока',
        'UF_DATE_SECOND_MONTH' => 'Дата окончания второго месяца испытательного срока',
        'UF_DATE_THIRD_MONTH' => 'Дата окончания третьего месяца испытательного срока',
        'UF_DATE_MEETING_1' => 'Дата первой встречи',
        'UF_DATE_MEETING_2' => 'Дата второй встречи',
        'UF_DATE_MEETING_3' => 'Дата третьей встречи'
    ];

    /**
     * @var string[]
     */
    public $ar_fields_bool = [
        'UF_MEET_BOOL_1' => 'Первая встреча проведена?',
        'UF_MEET_BOOL_2' => 'Вторая встреча проведена?',
        'UF_MEET_BOOL_3' => 'Третья встреча проведена?'
    ];

    /**
     * @var string[]
     */
    public $ar_fields_employee = [
        'UF_USER' => 'Сотрудник'
    ];

    /**
     * @param $type
     * @param $name
     * @param $title
     * @param $entity_id
     * @return void
     *
     */
    public function add_fields($type, $name, $title, $entity_id)
    {
        $oUserTypeEntity = new \CUserTypeEntity();

        $aUserFields = array(
            'ENTITY_ID' => 'CRM_' . $entity_id,
            'FIELD_NAME' => $name,
            'USER_TYPE_ID' => $type,
            'XML_ID' => 'XML_ID_' . $name,
            'SORT' => 500,
            'MULTIPLE' => 'N',
            'MANDATORY' => 'N',
            'SHOW_FILTER' => 'N',
            'SHOW_IN_LIST' => '',
            'EDIT_IN_LIST' => '',
            'IS_SEARCHABLE' => 'N',
            'EDIT_FORM_LABEL' => ['ru' => $title],
            'LIST_COLUMN_LABEL' => ['ru' => $title],
            'LIST_FILTER_LABEL' => ['ru' => $title]
        );

        $oUserTypeEntity->Add($aUserFields);

    }

    /**
     * @return void
     */
    public function add_smart_process()
    {
        $container = Service\Container::getInstance();
        $typeData_class = $container->getDynamicTypeDataClass();
        $type = $typeData_class::createObject();

        $type->set('TITLE', 'Испытательный срок')
            ->set('NAME', 'probation_period')
            ->set('CODE', 'probation_period')
            ->set('IS_USE_IN_USERFIELD_ENABLED', 'Y')
            ->set('IS_BIZ_PROC_ENABLED', 'Y')
            ->set('IS_AUTOMATION_ENABLED', 'Y')
            ->set('IS_STAGES_ENABLED', 'Y')
            ->set('IS_OBSERVERS_ENABLED', 'Y');

        $result = $type->save();

        if ($result->isSuccess()) {
            $entity_id = $result->getId();

            foreach ($this->ar_fields_str as $name => $title) {
                $this->add_fields('string', $name, $title, $entity_id);
            }

            foreach ($this->ar_fields_date as $name => $title) {
                $this->add_fields('datetime', $name, $title, $entity_id);
            }

            foreach ($this->ar_fields_bool as $name => $title) {
                $this->add_fields('boolean', $name, $title, $entity_id);
            }

            foreach ($this->ar_fields_employee as $name => $title) {
                $this->add_fields('employee', $name, $title, $entity_id);
            }

            $entityTypeName = \CCrmOwnerType::ResolveName($type->getEntityTypeId());

            $settings = [
                'TASKS_TASK|UF_CRM_TASK' => 'true',
            ];

            $userFieldsMap = UserField\UserFieldManager::getLinkedUserFieldsMap();

            foreach ($settings as $name => $isEnabled) {
                if (isset($userFieldsMap[$name])) {
                    UserField\UserFieldManager::enableEntityInUserField(
                        $userFieldsMap[$name],
                        $entityTypeName,
                        $isEnabled === 'true'
                    );
                }
            }
        }
    }
}

$migration = new MigrationProbationPeriod();

$migration->add_smart_process();

echo 'Смарт-процесс создан';