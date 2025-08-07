<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ContentFiles extends Model
{
    protected $table = 'content_files';

    protected $fillable = [
        'file_name',
        'file_path',
        'file_type',
        'created_at',
        'updated_at',
    ];

    public function create_file(array $post)
    {
        $file_name = $post['file_name'] ?? null;
        $file_path = $post['file_path'] ?? null;
        $file_type = $post['file_type'] ?? null;

        try {
            $validator = Validator::make($post, [
                'file_name' => 'required',
                'file_path' => 'required',
            ]);

            if ($validator->fails()) {
                return [
                    'message' => $validator->errors()->first(),
                    'success' => false,
                ];
            }

            $query = $this->create([
                'file_name' => $file_name,
                'file_path' => $file_path,
                'file_type' => $file_type,
            ]);

            if ($query) {
                $res = [
                    'message' => 'File created successfully.',
                    'file_id' => $query->id,
                    'success' => true,
                ];
            } else {
                $res = [
                    'message' => 'Failed to create file.',
                    'success' => false,
                ];
            }
        } catch (QueryException $e) {
            Log::error($e->getMessage());

            $res = [
                'message' => 'An error occurred while creating the file.',
                'success' => false,
            ];
        }

        return $res;
    }
}
