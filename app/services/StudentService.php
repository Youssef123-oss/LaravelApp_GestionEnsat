<?php

namespace App\Services;

use App\Models\Student;
use App\Repositories\StudentRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class StudentService
{
    public function __construct(private StudentRepositoryInterface $repo) {}

    public function list(int $perPage = 10)
    {
        return $this->repo->paginate($perPage);
    }

    public function get(int $id): Student
    {
        return $this->repo->findById($id);
    }

    public function create(array $data, ?UploadedFile $photo): Student
    {
        if ($photo) {
            $data['photo_path'] = $photo->store('students', 'public');
        }

        return $this->repo->create($data);
    }

    public function update(Student $student, array $data, ?UploadedFile $photo): Student
    {
        if ($photo) {
            if ($student->photo_path) {
                Storage::disk('public')->delete($student->photo_path);
            }
            $data['photo_path'] = $photo->store('students', 'public');
        }

        return $this->repo->update($student, $data);
    }

    public function delete(Student $student): void
    {
        if ($student->photo_path) {
            Storage::disk('public')->delete($student->photo_path);
        }
        $this->repo->delete($student);
    }
}
