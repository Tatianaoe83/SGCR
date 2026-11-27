<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    // Elemento dejó de usar SoftDeletes: los que ya estaban eliminados reaparecerían si no se purgan.
    public function up(): void
    {
        $ids = DB::table('elementos')->whereNotNull('deleted_at')->pluck('id_elemento');

        if ($ids->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($ids) {
            $docIds = DB::table('word_documents')->whereIn('elemento_id', $ids)->pluck('id');
            DB::table('document_chunks')->whereIn('word_document_id', $docIds)->delete();
            DB::table('word_documents')->whereIn('id', $docIds)->delete();
            DB::table('firmas')->whereIn('elemento_id', $ids)->delete();
            DB::table('puestos_relacion')->whereIn('elementoID', $ids)->delete();
            DB::table('control_cambios')->whereIn('id_elemento', $ids)->delete();
            DB::table('notificaciones_leidas')->whereIn('elemento_id', $ids)->delete();
            DB::table('propuestas_mejora')->whereIn('id_elemento', $ids)->delete();
            DB::table('elementos')->whereIn('id_elemento', $ids)->delete();
        });
    }

    public function down(): void
    {
    }
};
