<?php

namespace App\Repositories;

use App\Models\Student;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentStudentRepository implements StudentRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Student::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): Student
    {
        return Student::query()->findOrFail($id);
    }

    public function create(array $data): Student
    {
        return Student::query()->create($data);
    }

    public function update(Student $student, array $data): Student
    {
        $student->update($data);
        return $student;
    }

    public function delete(Student $student): void
    {
        $student->delete();
    }
}
