<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quản lý Sinh viên - Bài tập Chương 4</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; color: #333; padding: 20px; }
        h1 { text-align: center; margin-bottom: 30px; color: #1a73e8; }
        .container { max-width: 900px; margin: 0 auto; }
        .card { background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 20px; overflow: hidden; }
        .card-header { background: #1a73e8; color: #fff; padding: 12px 20px; font-size: 18px; font-weight: 600; }
        .card-header.bai5 { background: #e67e22; }
        .card-header.bai6 { background: #27ae60; }
        .card-body { padding: 15px 20px; }
        .btn-group { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 10px; }
        .btn { padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 500; color: #fff; transition: opacity 0.2s; }
        .btn:hover { opacity: 0.85; }
        .btn-blue { background: #1a73e8; }
        .btn-orange { background: #e67e22; }
        .btn-green { background: #27ae60; }
        .btn-purple { background: #8e44ad; }
        .result-box { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 6px; padding: 12px; margin-top: 10px; max-height: 400px; overflow-y: auto; font-family: 'Consolas', monospace; font-size: 13px; white-space: pre-wrap; display: none; }
        .result-box.show { display: block; }
        .input-group { display: flex; gap: 8px; align-items: center; margin-bottom: 10px; }
        .input-group input { padding: 8px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; width: 80px; }
        .input-group label { font-size: 14px; color: #555; }
        .loading { color: #999; font-style: italic; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 8px 12px; border: 1px solid #dee2e6; text-align: left; font-size: 13px; }
        th { background: #e9ecef; font-weight: 600; }
        tr:nth-child(even) { background: #f8f9fa; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Quản lý Sinh viên - Bài tập Chương 4</h1>

        {{-- BÀI 4 --}}
        <div class="card">
            <div class="card-header">Bài 4 – Query Builder & Eloquent nâng cao</div>
            <div class="card-body">
                <div class="btn-group">
                    <button class="btn btn-blue" onclick="fetchData('/bai4/students-cntt1', 'result4')">4.1 SV lớp CNTT1</button>
                    <button class="btn btn-blue" onclick="fetchStudentSubjects()">4.2 Môn học của SV</button>
                    <button class="btn btn-blue" onclick="fetchData('/bai4/count-by-class', 'result4')">4.3 Đếm SV theo lớp</button>
                    <button class="btn btn-blue" onclick="fetchData('/bai4/students-subject-count', 'result4')">4.4 SV + số môn đăng ký</button>
                </div>
                <div class="input-group" id="input42">
                    <label>Student ID:</label>
                    <input type="number" id="studentIdInput" value="5" min="1">
                    <button class="btn btn-purple" onclick="doFetchStudentSubjects()">Xem môn học</button>
                </div>
                <div id="result4" class="result-box"></div>
            </div>
        </div>

        {{-- BÀI 5 --}}
        <div class="card">
            <div class="card-header bai5">Bài 5 – Local Scope & Global Scope</div>
            <div class="card-body">
                <div class="btn-group">
                    <button class="btn btn-orange" onclick="fetchData('/bai5/active-students', 'result5')">SV Active (Local Scope)</button>
                    <button class="btn btn-orange" onclick="fetchData('/bai6/students', 'result5')">Tất cả SV (Global Scope: sắp xếp theo tên)</button>
                </div>
                <p style="font-size:13px; color:#888; margin-top:5px;">
                    * Global Scope tự động sắp xếp theo student_name ASC trong mọi query
                </p>
                <div id="result5" class="result-box"></div>
            </div>
        </div>

        {{-- BÀI 6 --}}
        <div class="card">
            <div class="card-header bai6">Bài 6 – Repository Pattern</div>
            <div class="card-body">
                <div class="btn-group">
                    <button class="btn btn-green" onclick="fetchData('/bai6/students', 'result6')">Tất cả SV</button>
                    <button class="btn btn-green" onclick="fetchStudentById()">Xem SV theo ID</button>
                    <button class="btn btn-green" onclick="fetchByClass()">SV theo lớp</button>
                    <button class="btn btn-green" onclick="showRegisterForm()">Đăng ký môn học</button>
                </div>

                <div class="input-group" id="input61" style="display:none;">
                    <label>Student ID:</label>
                    <input type="number" id="studentDetailId" value="1" min="1">
                    <button class="btn btn-purple" onclick="doFetchStudentById()">Xem</button>
                </div>

                <div class="input-group" id="input62" style="display:none;">
                    <label>Class ID:</label>
                    <input type="number" id="classIdInput" value="1" min="1">
                    <button class="btn btn-purple" onclick="doFetchByClass()">Xem</button>
                </div>

                <div class="input-group" id="input63" style="display:none;">
                    <label>Student ID:</label>
                    <input type="number" id="regStudentId" value="6" min="1">
                    <label>Subject ID:</label>
                    <input type="number" id="regSubjectId" value="1" min="1">
                    <button class="btn btn-purple" onclick="doRegisterSubject()">Đăng ký</button>
                </div>

                <div id="result6" class="result-box"></div>
            </div>
        </div>
    </div>

    <script>
        function fetchData(url, resultId) {
            const box = document.getElementById(resultId);
            box.className = 'result-box show';
            box.innerHTML = '<span class="loading">Đang tải...</span>';

            fetch(url)
                .then(r => r.json())
                .then(data => {
                    box.innerHTML = formatJson(data);
                })
                .catch(e => {
                    box.innerHTML = 'Lỗi: ' + e.message;
                });
        }

        function formatJson(data) {
            if (Array.isArray(data) && data.length > 0) {
                return renderTable(data);
            }
            if (typeof data === 'object' && data !== null && !Array.isArray(data)) {
                return renderTable([data]);
            }
            return JSON.stringify(data, null, 2);
        }

        function renderTable(arr) {
            if (arr.length === 0) return '<em>Không có dữ liệu</em>';
            const keys = Object.keys(arr[0]).filter(k => typeof arr[0][k] !== 'object');
            const objKeys = Object.keys(arr[0]).filter(k => typeof arr[0][k] === 'object' && arr[0][k] !== null);

            let html = '<table><thead><tr>';
            keys.forEach(k => html += '<th>' + k + '</th>');
            objKeys.forEach(k => html += '<th>' + k + '</th>');
            html += '</tr></thead><tbody>';

            arr.forEach(row => {
                html += '<tr>';
                keys.forEach(k => html += '<td>' + (row[k] ?? '-') + '</td>');
                objKeys.forEach(k => {
                    const val = row[k];
                    if (Array.isArray(val)) {
                        html += '<td>' + val.map(v => v.subject_name || v.student_name || JSON.stringify(v)).join(', ') + '</td>';
                    } else if (val) {
                        html += '<td>' + (val.class_name || val.student_name || JSON.stringify(val)) + '</td>';
                    } else {
                        html += '<td>-</td>';
                    }
                });
                html += '</tr>';
            });

            html += '</tbody></table>';
            return html;
        }

        // Bài 4.2
        function fetchStudentSubjects() {
            document.getElementById('input42').style.display = 'flex';
        }
        function doFetchStudentSubjects() {
            const id = document.getElementById('studentIdInput').value;
            fetchData('/bai4/student-subjects/' + id, 'result4');
        }

        // Bài 6
        function fetchStudentById() {
            hideAllInputs6();
            document.getElementById('input61').style.display = 'flex';
        }
        function doFetchStudentById() {
            const id = document.getElementById('studentDetailId').value;
            fetchData('/bai6/students/' + id, 'result6');
        }

        function fetchByClass() {
            hideAllInputs6();
            document.getElementById('input62').style.display = 'flex';
        }
        function doFetchByClass() {
            const id = document.getElementById('classIdInput').value;
            fetchData('/bai6/class/' + id + '/students', 'result6');
        }

        function showRegisterForm() {
            hideAllInputs6();
            document.getElementById('input63').style.display = 'flex';
        }
        function doRegisterSubject() {
            const studentId = document.getElementById('regStudentId').value;
            const subjectId = document.getElementById('regSubjectId').value;
            const box = document.getElementById('result6');
            box.className = 'result-box show';
            box.innerHTML = '<span class="loading">Đang đăng ký...</span>';

            fetch('/bai6/students/' + studentId + '/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ subject_id: subjectId })
            })
            .then(r => r.json())
            .then(data => { box.innerHTML = formatJson(data); })
            .catch(e => { box.innerHTML = 'Lỗi: ' + e.message; });
        }

        function hideAllInputs6() {
            document.getElementById('input61').style.display = 'none';
            document.getElementById('input62').style.display = 'none';
            document.getElementById('input63').style.display = 'none';
        }
    </script>
</body>
</html>
