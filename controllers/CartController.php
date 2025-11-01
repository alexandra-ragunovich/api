<?php
require_once "models/CartModel.php";

class CartController
{
    private $model;

    public function __construct($db)
    {
        $this->model = new CartModel($db);
    }

    public function handleRequest($method, $id = null)
    {
        switch ($method) {
            case 'GET':
                if ($id) {
                    $cart = $this->model->getById($id);
                    if ($cart) {
                        echo json_encode($cart);
                    } else {
                        http_response_code(404);
                        echo json_encode(["error" => "Not found"]);
                    }
                } else {
                    echo json_encode($this->model->getAll());
                }
                break;


            case 'POST':
                $data = json_decode(file_get_contents('php://input'), true);

                if (!isset($data['session_id'], $data['product_id'], $data['quantity'])) {
                    http_response_code(400);
                    echo json_encode(["error" => "Missing fields"]);
                    return;
                }

                $newId = $this->model->create($data);

                if ($newId) {
                    http_response_code(201);
                    echo json_encode(["id" => $newId]);
                } else {
                    http_response_code(400);
                    echo json_encode(["error" => "Invalid data or insert failed"]);
                }
                break;
            case 'PUT':
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(["error" => "ID required"]);
                    return;
                }
                $data = json_decode(file_get_contents('php://input'), true);
                if (!isset($data['session_id'], $data['product_id'], $data['quantity'])) {
                    http_response_code(400);
                    echo json_encode(["error" => "Missing fields"]);
                    return;
                }
                $updated = $this->model->update($id, $data);
                if ($updated) {
                    echo json_encode(["message" => "Updated"]);
                } else {
                    http_response_code(404);
                    echo json_encode(["error" => "Not found"]);
                }
                break;

            case 'DELETE':
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(["error" => "ID required"]);
                    return;
                }
                $deleted = $this->model->delete($id);
                if ($deleted) {
                    echo json_encode(["message" => "Deleted"]);
                } else {
                    http_response_code(404);
                    echo json_encode(["error" => "Not found"]);
                }
                break;

            default:
                http_response_code(405);
                echo json_encode(["error" => "Method not allowed"]);
                break;
        }
    }
}
