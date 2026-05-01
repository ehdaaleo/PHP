<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = Post::query()
            ->with('user:id,name,email')
            ->latest()
            ->get();

        return $this->respond(true, $posts, 'Posts fetched successfully.');
    }

    public function show(Post $post): JsonResponse
    {
        return $this->respond(true, $post->load('user:id,name,email'), 'Post fetched successfully.');
    }

    public function store(Request $request): JsonResponse
    {
        $validator = $this->validator($request);

        if ($validator->fails()) {
            return $this->validationFailed($validator->errors()->toArray());
        }

        $post = Post::create([
            'title' => $request->string('title')->trim(),
            'content' => $request->string('content')->trim(),
            'user_id' => $request->user()->id,
        ]);

        return $this->respond(true, $post->load('user:id,name,email'), 'Post created successfully.', 201);
    }

    public function update(Request $request, Post $post): JsonResponse
    {
        if ((int) $post->user_id !== (int) $request->user()->id) {
            return $this->respond(false, null, 'Forbidden.', 403);
        }

        $validator = $this->validator($request);

        if ($validator->fails()) {
            return $this->validationFailed($validator->errors()->toArray());
        }

        $post->update([
            'title' => $request->string('title')->trim(),
            'content' => $request->string('content')->trim(),
        ]);

        return $this->respond(true, $post->load('user:id,name,email'), 'Post updated successfully.');
    }

    public function destroy(Request $request, Post $post): JsonResponse
    {
        if ((int) $post->user_id !== (int) $request->user()->id) {
            return $this->respond(false, null, 'Forbidden.', 403);
        }

        $post->delete();

        return $this->respond(true, null, 'Post deleted successfully.');
    }

    private function validator(Request $request): \Illuminate\Validation\Validator
    {
        return Validator::make($request->all(), [
            'title' => ['required', 'string', 'min:3'],
            'content' => ['required', 'string'],
        ]);
    }

    private function respond(bool $success, mixed $data, string $message, int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => $success,
            'data' => $data,
            'message' => $message,
        ], $status);
    }

    private function validationFailed(array $errors): JsonResponse
    {
        return response()->json([
            'success' => false,
            'data' => null,
            'message' => 'Validation Failed',
            'errors' => $errors,
        ], 422);
    }
}
