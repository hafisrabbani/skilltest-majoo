<?php

namespace App\Modules\User\Controllers;

use App\Controllers\BaseController;
use App\Modules\User\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Services\RedisService;
class UserController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * POST /api/users/register
     */
    public function register(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);

        if (
            empty($payload['name']) ||
            empty($payload['email'])
        ) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'name and email are required'
            ]);
        }

        if($this->userModel->emailExists($payload['email'])) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Email already exist'
            ]);
        }

        $userId = $this->userModel->insert([
            'name'  => $payload['name'],
            'email' => $payload['email'],
        ]);

        $redis = new RedisService();

        try {
            $redis->publish('user.created', [
                'user_id'    => $userId,
                'name'       => $payload['name'],
                'email'      => $payload['email'],
                'created_at' => date('c'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', $e->getMessage());
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'user_id' => $userId
        ]);
    }

    /**
     * GET /api/users
     */
    public function index(): ResponseInterface
    {
        return $this->response->setJSON([
            'data' => $this->userModel->findAll()
        ]);
    }

    /**
     * GET /api/users/{id}
     */
    public function detail(int $id): ResponseInterface
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return $this->response->setStatusCode(404)->setJSON([
                'message' => 'User not found'
            ]);
        }

        return $this->response->setJSON($user);
    }
}
