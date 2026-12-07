<?php
namespace App\Controllers;

use App\Core\{Auth, Model};

/**
 * Kelas dasar untuk menu CRUD. Turunan hanya mengisi config() dan, bila perlu,
 * override beforeSave() / actions() / perform() (polimorfisme).
 */
abstract class ResourceController extends Controller
{
    abstract protected function config(): array;
    protected function beforeSave(Model $m): void {}
    /** Tombol aksi tambahan per baris: [['do'=>..., 'label'=>..., 'icon'=>..., 'prompt'=>?, 'default'=>?]] */
    protected function actions(Model $m): array { return []; }
    protected function perform(string $do, Model $m, string $value): void {}

    public function index(): void
    {
        $c = $this->config();
        $this->guard($c['menu']);
        $tabs = $c['tabs'] ?? ['Semua' => '1=1'];
        $tab = $_GET['tab'] ?? array_key_first($tabs);
        if (!isset($tabs[$tab])) $tab = array_key_first($tabs);
        $model = $c['model'];
        $items = $model::where('(' . ($c['base'] ?? '1=1') . ') AND (' . $tabs[$tab] . ')', [], $c['order'] ?? 'id DESC');
        $this->render('resource', [
            'title' => $c['title'], 'page' => $c['menu'], 'canAdd' => true, 'c' => $c, 'items' => $items, 'tabs' => array_keys($tabs), 'tab' => $tab,
            'summary' => isset($c['summary']) ? ($c['summary'])() : [], 'rowActions' => fn(Model $m) => $this->actions($m),
        ]);
    }

    public function save(): void
    {
        $c = $this->config();
        $this->guard($c['menu']);
        $this->verifyCsrf();
        $model = $c['model'];
        $id = (int)($_POST['id'] ?? 0);
        $m = $id ? $model::find($id) : new $model();
        if (!$m) { flash('Data tidak ditemukan.'); $this->redirect(url($c['menu'])); }
        $data = [];
        foreach ($c['fields'] as $f) {
            $v = $_POST[$f[0]] ?? null;
            $data[$f[0]] = match ($f[2]) {
                'number' => max(0, (float)$v),
                'fk' => ($v === '' || $v === null) ? null : (int)$v,
                default => trim((string)$v),
            };
        }
        $m->fill($data);
        $this->beforeSave($m);
        $m->save();
        flash('Data tersimpan.');
        $this->redirect(url($c['menu']));
    }

    public function delete(): void
    {
        $c = $this->config();
        $this->guard($c['menu']);
        $this->verifyCsrf();
        $model = $c['model'];
        $m = $model::find((int)($_POST['id'] ?? 0));
        if ($m) { $m->delete(); flash('Data dihapus.'); }
        $this->redirect(url($c['menu']));
    }

    public function act(): void
    {
        $c = $this->config();
        $this->guard($c['menu']);
        $this->verifyCsrf();
        $model = $c['model'];
        $m = $model::find((int)($_POST['id'] ?? 0));
        $do = (string)($_POST['do'] ?? '');
        if (!$m || !in_array($do, array_column($this->actions($m), 'do'), true)) $this->abort(403, 'Aksi tidak diizinkan.');
        $this->perform($do, $m, (string)($_POST['value'] ?? ''));
        $this->redirect(url($c['menu']));
    }

    /** Opsi untuk field select/fk dari daftar model: [id => label]. */
    protected function options(array $models, string $label): array
    {
        $o = []; foreach ($models as $m) $o[$m->id] = $m->$label; return $o;
    }
}
