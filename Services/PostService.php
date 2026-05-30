<?php

namespace app\services;

use app\models\Post;

class PostService
{
    public function getAll()
    {
        return Post::find()->all();
    }

    public function getById($id)
    {
        return Post::findOne($id);
    }

    public function create($data)
    {
        $post = new Post();
        $post->load($data, '');
        if ($post->save()) {
            return $post;
        }
        return $post->errors;
    }

    public function update($id, $data)
    {
        $post = Post::findOne($id);
        if (!$post) return null;

        $post->load($data, '');
        $post->save();
        return $post;
    }

    public function delete($id)
    {
        $post = Post::findOne($id);
        if ($post) {
            return $post->delete();
        }
        return false;
    }
}