<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

class RemoveBphFeature extends Migration
{
    public function up()
    {
        $ordinaryDivisionId = null;
        if ($this->db->fieldExists('division_type', 'divisions')) {
            $bphDivision = $this->db->table('divisions')
                ->select('id')
                ->where('division_type', 'bph')
                ->orderBy('id', 'ASC')
                ->get()
                ->getRowArray();
            $ordinaryDivisionId = $bphDivision === null ? null : (int) $bphDivision['id'];
        }

        $unassignedMembers = $this->db->table('members')
            ->where('division_id', null)
            ->countAllResults();
        if ($unassignedMembers > 0) {
            if ($ordinaryDivisionId === null) {
                throw new RuntimeException('Anggota tanpa divisi ditemukan, tetapi divisi BPH untuk mengalihkannya tidak ada.');
            }

            $this->db->table('members')
                ->where('division_id', null)
                ->update(['division_id' => $ordinaryDivisionId]);
        }

        if ($this->db->fieldExists('division_id', 'members')) {
            $this->forge->modifyColumn('members', [
                'division_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => false,
                ],
            ]);
        }
        if ($this->db->fieldExists('division_type', 'divisions')) {
            $this->forge->dropColumn('divisions', 'division_type');
        }

        foreach (['bph_poster_settings', 'landing_page_bph'] as $table) {
            if ($this->db->tableExists($table)) {
                $this->forge->dropTable($table, true);
            }
        }

        $organizationSettingsTable = 'landing_page_organization_settings';
        if ($this->db->tableExists($organizationSettingsTable)) {
            foreach (['organization_bph_title', 'organization_bph_description'] as $column) {
                if ($this->db->fieldExists($column, $organizationSettingsTable)) {
                    $this->forge->dropColumn($organizationSettingsTable, $column);
                }
            }
        }
    }

    public function down()
    {
        throw new RuntimeException('Penghapusan fitur dan data BPH bersifat permanen; pulihkan database dari backup untuk membatalkannya.');
    }
}
