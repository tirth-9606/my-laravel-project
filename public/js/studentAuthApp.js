var app = angular.module('gmcaPortalApp');

app.controller('StudentAuthController', ['$scope', '$http', '$window', function ($scope, $http, $window) {
    $scope.students = [
        { id: '101', rollNo: '26GMCA31', name: 'Abhay Kanani', username: 'abhay_111', password: 'password123', photo: '/photo/person1.jpeg' },
        { id: '102', rollNo: '26GMCA24', name: 'Tirth Patel', username: 'tirth_111', password: 'password123', photo: '/photo/person2.jpeg' },
        { id: '103', rollNo: '26GMCA28', name: 'Vishvjitsinh Gohil', username: 'vishvjitsinh_111', password: 'password123', photo: '/photo/person3.jpeg' }
    ];

    $scope.loggedInUsername = $window.ACTIVE_USERNAME || '';
    $scope.loggedInStudent = $scope.students.find(function (s) {
        return s.username.toLowerCase() === $scope.loggedInUsername.toLowerCase();
    }) || null;

    $scope.directLogin = function (student) {
        if ($scope.loggedInStudent && $scope.loggedInStudent.id === student.id) {
            $window.location.href = '/about-us?id=' + student.id;
            return;
        }

        var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        $http.post('/login', { username: student.username, password: student.password }, {
            headers: { 'X-CSRF-TOKEN': csrf }
        }).then(function (response) {
            if (response.data && response.data.status === 'success') {
                $window.location.reload();
            } else {
                alert(response.data.message || 'Login failed');
            }
        });
    };
}]);