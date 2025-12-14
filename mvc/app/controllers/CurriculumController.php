<?php
class CurriculumController {
    private $model;
    private $validator;
    public function __construct(CurriculumModel $m, Validator $v){ $this->model=$m; $this->validator=$v; }

    public function paginate($p) {
        // Handle request para sa dropdown ng courses
        if(isset($p['get_courses'])) {
            return ['status'=>'success', 'data'=>$this->model->getCourses()];
        }
        return $this->model->paginate($p['search']??'', (int)($p['page']??1));
    }

    public function store($in) {
        // Validation
        $this->validator->required('name', $in['name']??'');
        $this->validator->required('course_id', $in['course_id']??''); // <-- ID ang kailangan
        $this->validator->required('year_level', $in['year_level']??'');
        $this->validator->required('semester', $in['semester']??'');

        if($this->validator->hasErrors()) return ['status'=>'error','errors'=>$this->validator->getErrors()];
        
        $this->model->create([
            'name'        => $in['name'],        // e.g. "IT 101"
            'course_id'   => $in['course_id'],   // Linked to Course
            'description' => $in['description'] ?? '',
            'year_level'  => $in['year_level'],
            'semester'    => $in['semester'],
            'status'      => $in['status'] ?? 'Active'
        ]);
        return ['status'=>'success'];
    }

    public function update($id, $in) {
        $this->validator->required('name', $in['name']??'');
        $this->validator->required('course_id', $in['course_id']??'');

        if($this->validator->hasErrors()) return ['status'=>'error','errors'=>$this->validator->getErrors()];

        $this->model->update($id, [
            'name'        => $in['name'],
            'course_id'   => $in['course_id'],
            'description' => $in['description'] ?? '',
            'year_level'  => $in['year_level'],
            'semester'    => $in['semester'],
            'status'      => $in['status'] ?? 'Active'
        ]);
        return ['status'=>'success'];
    }

    public function destroy($id) { $this->model->delete($id); return ['status'=>'success']; }
}
?>