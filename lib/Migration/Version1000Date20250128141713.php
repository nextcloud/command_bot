<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\CommandBot\Migration;

use Closure;
use OCP\DB\ISchemaWrapper;
use OCP\DB\Schema\ColumnType;
use OCP\Migration\IOutput;
use OCP\Migration\SimpleMigrationStep;

class Version1000Date20250128141713 extends SimpleMigrationStep {
	/**
	 * @param IOutput $output
	 * @param Closure(): ISchemaWrapper $schemaClosure
	 * @param array $options
	 * @return null|ISchemaWrapper
	 */
	#[\Override]
	public function changeSchema(IOutput $output, Closure $schemaClosure, array $options): ?ISchemaWrapper {
		/** @var ISchemaWrapper $schema */
		$schema = $schemaClosure();
		if (!$schema->hasTable('tcb_commands')) {
			$table = $schema->createTable('tcb_commands');
			$table->addColumn('id', ColumnType::Bigint, [
				'autoincrement' => true,
				'notnull' => true,
				'length' => 20,
			]);

			$table->addColumn('token', ColumnType::String, [
				'notnull' => true,
				'length' => 64,
			]);
			$table->addColumn('command', ColumnType::String, [
				'notnull' => true,
				'length' => 128,
			]);
			$table->addColumn('message', ColumnType::Text, [
				'notnull' => false,
			]);
			$table->addColumn('count', ColumnType::Bigint, [
				'notnull' => false,
				'default' => 0,
			]);

			$table->setPrimaryKey(['id']);
			$table->addUniqueIndex(['token', 'command'], 'tcb_commands_token');
			return $schema;
		}
		return null;
	}
}
