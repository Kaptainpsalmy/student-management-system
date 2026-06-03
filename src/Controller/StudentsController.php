<?php
declare(strict_types=1);

namespace App\Controller;

class StudentsController extends AppController
{
    // DASHBOARD
    public function dashboard()
    {
        $totalStudents = $this->Students->find()->count();

        $newestStudents = $this->Students->find('all')
            ->order(['created' => 'DESC'])
            ->limit(5)
            ->all();

        $gradeCounts = $this->Students->find()
            ->select(['grade', 'count' => $this->Students->find()->func()->count('*')])
            ->group('grade')
            ->where(['grade IS NOT' => null])
            ->all();

        $this->set(compact('totalStudents', 'newestStudents', 'gradeCounts'));
    }

    // LIST ALL STUDENTS
    public function index()
    {
        $search = $this->request->getQuery('search');

        $query = $this->Students->find('all');

        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'name LIKE' => "%$search%",
                    'email LIKE' => "%$search%",
                    'grade LIKE' => "%$search%",
                ]
            ]);
        }

        $query->order(['name' => 'ASC']);

        $students = $this->paginate($query);
        $this->set(compact('students', 'search'));
    }

    // VIEW SINGLE STUDENT
    public function view($id = null)
    {
        $student = $this->Students->get($id);
        $this->set(compact('student'));
    }

    // ADD NEW STUDENT
    public function add()
    {
        $student = $this->Students->newEmptyEntity();

        if ($this->request->is('post')) {
            $student = $this->Students->patchEntity($student, $this->request->getData());

            if ($this->Students->save($student)) {
                $this->Flash->success(__('Student has been saved successfully.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Could not save student. Please fix the errors and try again.'));
        }

        $this->set(compact('student'));
    }

    // EDIT STUDENT
    public function edit($id = null)
    {
        $student = $this->Students->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $student = $this->Students->patchEntity($student, $this->request->getData());

            if ($this->Students->save($student)) {
                $this->Flash->success(__('Student has been updated successfully.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Could not update student. Please fix the errors and try again.'));
        }

        $this->set(compact('student'));
    }

    // DELETE STUDENT
    public function delete($id = null)
    {
        $student = $this->Students->get($id);

        if ($this->Students->delete($student)) {
            $this->Flash->success(__('Student has been deleted.'));
        } else {
            $this->Flash->error(__('Could not delete student.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    // EXPORT TO CSV
    public function export()
    {
        $students = $this->Students->find('all')->order(['name' => 'ASC'])->all();

        $this->setResponse($this->getResponse()->withDownload('students_' . date('Y-m-d') . '.csv'));

        $csv = "ID,Name,Email,Phone,Grade,Created\n";

        foreach ($students as $student) {
            $csv .= implode(',', [
                $student->id,
                '"' . str_replace('"', '""', $student->name) . '"',
                $student->email,
                $student->phone ?? '',
                $student->grade ?? '',
                $student->created->format('Y-m-d')
            ]) . "\n";
        }

        $this->autoRender = false;
        return $this->getResponse()->withStringBody($csv);
    }
}
