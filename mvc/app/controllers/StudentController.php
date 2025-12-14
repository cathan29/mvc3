<?php
class StudentController {
    private $model;
    private $validator;
    public function __construct(StudentModel $m, Validator $v){ 
        $this->model = $m; 
        $this->validator = $v; 
    }

    public function paginate($p) {
        return $this->model->paginate($p['search'] ?? '', (int)($p['page'] ?? 1));
    }

    // Helper: Check kung may numbers
    private function hasNumbers($text) {
        return preg_match('/[0-9]/', $text);
    }

    public function store($in) {
        // 1. Validation
        $this->validator->required('first_name', $in['first_name']??'');
        $this->validator->required('last_name', $in['last_name']??'');
        $this->validator->required('course_id', $in['course_id']??''); 
        $this->validator->required('year_level', $in['year_level']??'');
        $this->validator->required('address', $in['address']??''); // <-- REQUIRED ADDRESS

        if ($this->validator->hasErrors()) return ['status'=>'error', 'errors'=>$this->validator->getErrors()];

        // Custom Validation: BAWAL ANG NUMBERS SA PANGALAN
        if ($this->hasNumbers($in['first_name']) || $this->hasNumbers($in['last_name']) || $this->hasNumbers($in['middle_name'])) {
            return ['status' => 'error', 'message' => 'Names cannot contain numbers!'];
        }

        // 2. Generate ID
        $code = $this->model->getCourseCode($in['course_id']);
        $auto_id = $this->model->generateId($code);

        // 3. Save
        $this->model->create([
            'student_id'  => $auto_id,
            'first_name'  => trim($in['first_name']),
            'middle_name' => trim($in['middle_name']),
            'last_name'   => trim($in['last_name']),
            'suffix'      => trim($in['suffix']),
            'course_id'   => $in['course_id'],
            'year_level'  => $in['year_level'],
            'phone'       => $in['phone'],
            'address'     => trim($in['address']) // <-- SAVE ADDRESS
        ]);

        return ['status' => 'success', 'new_id' => $auto_id];
    }

    public function update($id, $in) {
        $this->validator->required('first_name', $in['first_name']??'');
        $this->validator->required('last_name', $in['last_name']??'');
        $this->validator->required('address', $in['address']??''); // <-- REQUIRED ADDRESS

        if ($this->validator->hasErrors()) return ['status'=>'error', 'errors'=>$this->validator->getErrors()];

        // Custom Validation
        if ($this->hasNumbers($in['first_name']) || $this->hasNumbers($in['last_name']) || $this->hasNumbers($in['middle_name'])) {
            return ['status' => 'error', 'message' => 'Names cannot contain numbers!'];
        }

        $this->model->update($id, [
            'first_name'  => trim($in['first_name']),
            'middle_name' => trim($in['middle_name']),
            'last_name'   => trim($in['last_name']),
            'suffix'      => trim($in['suffix']),
            'course_id'   => $in['course_id'],
            'year_level'  => $in['year_level'],
            'phone'       => $in['phone'],
            'address'     => trim($in['address']) // <-- UPDATE ADDRESS
        ]);

        return ['status' => 'success'];
    }

    public function destroy($id) {
        $this->model->delete($id);
        return ['status' => 'success'];
    }
}
?>