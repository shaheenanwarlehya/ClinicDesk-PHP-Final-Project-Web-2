<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/CSRF.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../models/SpecializationModel.php';

class SpecializationController
{
    private SpecializationModel $specModel;

    public function __construct()
    {
        $this->specModel = new SpecializationModel();
    }

    public function index(): void
    {
        Auth::requireRole('admin');

        $specializations = $this->specModel->getAll();
        $pageTitle = "Manage Specializations";
        require_once __DIR__ . '/../views/specializations/index.php';
    }

    public function create(): void
    {
        Auth::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '?page=specializations');
        }

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flash('error', 'Security token validation failed.', 'danger');
            redirect(BASE_URL . '?page=specializations');
        }

        $name = trim($_POST['name'] ?? '');

        if (empty($name)) {
            flash('error', 'Specialization name is strictly required.', 'danger');
            redirect(BASE_URL . '?page=specializations');
        }

        if ($this->specModel->findByName($name)) {
            flash('error', 'Constraint Error: This specialization already exists in the system.', 'warning');
            redirect(BASE_URL . '?page=specializations');
        }

        $this->specModel->create($name);
        flash('success', 'New medical specialization added successfully.', 'success');
        redirect(BASE_URL . '?page=specializations');
    }

    public function delete(): void
    {
        Auth::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            flash('error', 'Unauthorized method traversal for data deletion.', 'danger');
            redirect(BASE_URL . '?page=specializations');
        }

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flash('error', 'Security token validation failed.', 'danger');
            redirect(BASE_URL . '?page=specializations');
        }

        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {
            flash('error', 'Invalid parameter key identity constraint.', 'danger');
            redirect(BASE_URL . '?page=specializations');
        }

        if (!$this->specModel->isSafeToDelete($id)) {
            flash('error', 'Integrity Constraint Failed: Cannot delete this specialization because active doctors are currently assigned to it.', 'danger');
        } else {
            $this->specModel->delete($id);
            flash('success', 'The specialization has been removed successfully from system records.', 'success');
        }

        redirect(BASE_URL . '?page=specializations');
    }

    public function edit(): void
    {
        Auth::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '?page=specializations');
        }

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flash('error', 'Security token validation failed.', 'danger');
            redirect(BASE_URL . '?page=specializations');
        }

        $id = (int)($_GET['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');

        if ($id <= 0 || empty($name)) {
            flash('error', 'Invalid specialization parameter constraints.', 'danger');
            redirect(BASE_URL . '?page=specializations');
        }

        $existing = $this->specModel->findByName($name);
        if ($existing && (int)$existing['id'] !== $id) {
            flash('error', 'Constraint Error: This specialization name already exists in the system.', 'warning');
            redirect(BASE_URL . '?page=specializations');
        }

        $this->specModel->update($id, $name);
        flash('success', 'Medical specialization updated successfully.', 'success');
        redirect(BASE_URL . '?page=specializations');
    }
}
