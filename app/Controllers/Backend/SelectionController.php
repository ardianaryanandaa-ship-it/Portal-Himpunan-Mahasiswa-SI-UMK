<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Models\AspirasiModel;
use App\Models\DivisionModel;
use App\Models\EventModel;
use App\Models\FaqModel;
use App\Models\MemberModel;
use App\Models\NewsModel;
use App\Models\PenggunaModel;
use App\Models\RecruitmentPeriodModel;
use App\Models\WorkProgramModel;
use CodeIgniter\HTTP\RedirectResponse;

class SelectionController extends BaseController
{
    public function aspirations(): RedirectResponse
    {
        return $this->deleteWithModel(AspirasiModel::class, 'admin/aspirasi', 'aspirasi');
    }

    public function divisions(): RedirectResponse
    {
        $model = model(DivisionModel::class);

        return $this->processSelection(
            'admin/divisi',
            'divisi',
            static function (int $id) use ($model): bool {
                if ($model->find($id) === null || model(MemberModel::class)->where('division_id', $id)->countAllResults() > 0) {
                    return false;
                }

                return $model->delete($id) !== false;
            },
            'Divisi yang masih memiliki anggota harus dikosongkan terlebih dahulu.'
        );
    }

    public function faqs(): RedirectResponse
    {
        return $this->deleteWithModel(FaqModel::class, 'admin/faq', 'FAQ');
    }

    public function news(): RedirectResponse
    {
        return $this->deleteWithModel(NewsModel::class, 'admin/berita', 'berita');
    }

    public function events(): RedirectResponse
    {
        return $this->deleteWithModel(EventModel::class, 'admin/event', 'event');
    }

    public function workPrograms(): RedirectResponse
    {
        return $this->deleteWithModel(WorkProgramModel::class, 'admin/proker', 'program kerja');
    }

    public function users(): RedirectResponse
    {
        $model = model(PenggunaModel::class);
        $currentUserId = (int) session('user_id');

        return $this->processSelection(
            'admin/pengguna',
            'pengguna',
            static function (int $id) use ($model, $currentUserId): bool {
                if ($id === $currentUserId || $model->find($id) === null) {
                    return false;
                }

                return $model->delete($id) !== false;
            },
            'Akun yang sedang digunakan tidak dapat dihapus.'
        );
    }

    public function recruitmentPeriods(): RedirectResponse
    {
        return $this->deleteWithModel(RecruitmentPeriodModel::class, 'admin/rekrutmen', 'periode rekrutmen');
    }

    public function members(): RedirectResponse
    {
        return $this->deleteWithModel(MemberModel::class, 'admin/divisi/anggota', 'anggota');
    }

    private function deleteWithModel(string $modelClass, string $redirectPath, string $label): RedirectResponse
    {
        $model = model($modelClass);

        return $this->processSelection($redirectPath, $label, static function (int $id) use ($model): bool {
            if ($model->find($id) === null) {
                return false;
            }

            return $model->delete($id) !== false;
        });
    }

    private function processSelection(string $redirectPath, string $label, callable $delete, ?string $failureHint = null): RedirectResponse
    {
        $submittedIds = $this->request->getPost('ids');
        if (! is_array($submittedIds) || $submittedIds === []) {
            return redirect()->back()->with('error', 'Pilih setidaknya satu data untuk dihapus.');
        }

        $ids = [];
        foreach ($submittedIds as $submittedId) {
            $id = filter_var($submittedId, FILTER_VALIDATE_INT);
            if ($id === false || $id < 1) {
                return redirect()->back()->with('error', 'Daftar data yang dipilih tidak valid.');
            }
            $ids[] = $id;
        }

        $deleted = 0;
        $failed = 0;
        foreach (array_unique($ids) as $id) {
            if ($delete($id)) {
                $deleted++;
            } else {
                $failed++;
            }
        }

        $response = redirect()->to(site_url($redirectPath));
        if ($deleted > 0) {
            $response->with('message', $deleted . ' ' . $label . ' berhasil dihapus.');
        }
        if ($failed > 0) {
            $message = $failed . ' ' . $label . ' tidak dapat dihapus.';
            if ($failureHint !== null) {
                $message .= ' ' . $failureHint;
            }
            $response->with($deleted > 0 ? 'warning' : 'error', $message);
        }

        return $response;
    }
}
