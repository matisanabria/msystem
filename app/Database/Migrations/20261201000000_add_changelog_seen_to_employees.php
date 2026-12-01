<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tracks how many changelog entries each employee has already been told about, so the header can toast
 * "the system was updated" once per new entry. Existing employees are backfilled to the current count
 * so deploying this does not toast the whole history.
 */
class Migration_add_changelog_seen_to_employees extends Migration
{
    public function up(): void
    {
        $employees = $this->db->prefixTable('employees');

        if (! $this->db->fieldExists('changelog_seen', 'employees')) {
            $this->db->query("ALTER TABLE `$employees` ADD COLUMN `changelog_seen` INT NULL DEFAULT NULL");
        }

        $entries = include APPPATH . 'Data/changelog.php';
        $this->db->query("UPDATE `$employees` SET `changelog_seen` = ? WHERE `changelog_seen` IS NULL", [count($entries)]);
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE `' . $this->db->prefixTable('employees') . '` DROP COLUMN `changelog_seen`');
    }
}
