<?php
class CourseController {
    private $model;
    private $validator;
    public function __construct(CourseModel $m, Validator $v){ $this->model=$m; $this->validator=$v; }

    public function paginate($p) {
        // Handle Request para sa listahan ng Departments
        if(isset($p['get_depts'])) {
            return ['status'=>'success', 'data'=>$this->model->getDepartments()];
        }
        // Handle Request para sa listahan ng All Courses
        if(isset($p['get_all'])) {
            return ['status'=>'success', 'data'=>$this->model->getAll()];
        }
        
        return $this->model->paginate($p['search']??'', (int)($p['page']??1));
    }

    public function store($in) {
        // Validation
        $this->validator->required('code', $in['code']??'');
        $this->validator->required('description', $in['description']??'');
        $this->validator->required('department_id', $in['department_id']??''); // Required ang Dept

        if($this->validator->hasErrors()) return ['status'=>'error','errors'=>$this->validator->getErrors()];
        
        $this->model->create([
            'code'          => strtoupper($in['code']), // Auto Uppercase (bsit -> BSIT)
            'description'   => $in['description'],
            'department_id' => $in['department_id']
        ]);
        return ['status'=>'success'];
    }

    public function update($id, $in) {
        $this->validator->required('code', $in['code']??'');
        $this->validator->required('department_id', $in['department_id']??'');

        if($this->validator->hasErrors()) return ['status'=>'error','errors'=>$this->validator->getErrors()];

        $this->model->update($id, [
            'code'          => strtoupper($in['code']),
            'description'   => $in['description'],
            'department_id' => $in['department_id']
        ]);
        return ['status'=>'success'];
    }

    public function destroy($id) { $this->model->delete($id); return ['status'=>'success']; }
}
?>