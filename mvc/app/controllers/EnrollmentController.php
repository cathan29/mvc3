<?php
class EnrollmentController {
    private $model;
    private $validator;
    public function __construct(EnrollmentModel $m, Validator $v){ $this->model=$m; $this->validator=$v; }

    public function handleRequest($p) {
        if(isset($p['get_student'])) return ['status'=>'success', 'data'=>$this->model->getStudentInfo($p['student_id'])];
        if(isset($p['get_subjects'])) return ['status'=>'success', 'data'=>$this->model->getSubjectsToEnroll($p['course_id'], $p['year'], $p['sem'])];
        if(isset($p['get_student_subjects'])) return ['status'=>'success', 'data'=>$this->model->getStudentSubjects($p['student_id'])];
        
        // ⭐ NEW: Search Handlers
        if(isset($p['search_student'])) return ['status'=>'success', 'data'=>$this->model->searchStudents($p['keyword'])];
        if(isset($p['search_masterlist'])) return ['status'=>'success', 'data'=>$this->model->searchMasterlist($p['keyword'])];

        return ['status'=>'error', 'message'=>'Invalid Request'];
    }

    public function store($in) {
        $this->validator->required('student_id', $in['student_id']??'');
        $this->validator->required('school_year', $in['school_year']??'');
        if(!isset($in['subjects']) || empty($in['subjects'])) return ['status'=>'error', 'message'=>'Please select at least one subject.'];
        if($this->validator->hasErrors()) return ['status'=>'error', 'errors'=>$this->validator->getErrors()];

        $this->model->enrollStudent($in['student_id'], $in['subjects'], $in['school_year'], $in['semester']);
        return ['status'=>'success', 'message'=>'Enrollment Successful!'];
    }
}
?>