<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaContents extends Model
{
    use HasFactory;

    protected $table = 'media_contents';

    protected $fillable = [
        'url',
        'file_name',
        'key_name',
        'file_key',
        'org_name',
        'org_type',
        'org_size',
        'file_ext',
        'width',
        'height',
        'delete_flg',
    ];

    public function createMedia(array $params = [])
    {
        $validator = validate($params, [
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,svg,pdf|max:2048',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $file = $params['file'];
        $file_name = $params['file_name'];

        $org_name = $file->getClientOriginalName();
        $org_type = $file->getClientMimeType();
        $org_size = $file->getSize();
        $file_ext = $file->getClientOriginalExtension();
        $width = getimagesize($file)[0] ?? 0;
        $height = getimagesize($file)[1] ?? 0;

        $insert = $this->create([
            'url' => null,
            'file_name' => $file_name,
            'key_name' => null,
            'file_key' => null,
            'org_name' => $org_name,
            'org_type' => $org_type,
            'org_size' => $org_size,
            'file_ext' => $file_ext,
            'width' => $width,
            'height' => $height,
            'delete_flg' => NOT_DELETED,
        ]);

        return [
            'success' => true,
            'content_id' => $insert->id,
        ];
    }

    public function hardDeleteMedia($media_id)
    {
        $validator = validate(['media_id' => $media_id], [
            'media_id' => 'required',
        ]);
        if (!$validator['success']) {
            return $validator;
        }

        $file = $this->find($media_id);

        if (!$file) {
            return [
                'success' => false,
                'message' => 'File not found.',
            ];
        }

        $file->delete();

        return [
            'success' => true,
            'message' => 'File deleted successfully.',
        ];
    }
}
