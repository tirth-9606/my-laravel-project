var app = angular.module('gmcaPortalApp', []);

app.controller('SliderController', ['$scope', '$interval', function ($scope, $interval) {
    $scope.slides = [
        { image: '/photo/banner1.jpeg', title: 'First Dedicated Government MCA College in Gujarat' },
        { image: '/photo/banner2.jpeg', title: 'State-of-the-Art Modern Infrastructure' },
        { image: '/photo/banner3.jpeg', title: 'Academic Excellence & Placement Support' }
    ];

    $scope.currentIndex = 0;
    var timer = null;

    $scope.isCurrentSlideIndex = function (index) { return $scope.currentIndex === index; };
    $scope.nextSlide = function () { $scope.currentIndex = ($scope.currentIndex < $scope.slides.length - 1) ? $scope.currentIndex + 1 : 0; };
    $scope.prevSlide = function () {
        $scope.currentIndex = ($scope.currentIndex > 0) ? $scope.currentIndex - 1 : $scope.slides.length - 1;
        $scope.restartTimer();
    };
    $scope.setCurrentSlideIndex = function (index) {
        $scope.currentIndex = index;
        $scope.restartTimer();
    };
    $scope.startTimer = function () {
        if (!timer) { timer = $interval(function () { $scope.nextSlide(); }, 5000); }
    };
    $scope.stopTimer = function () {
        if (timer) { $interval.cancel(timer); timer = null; }
    };
    $scope.restartTimer = function () { $scope.stopTimer(); $scope.startTimer(); };
    $scope.startTimer();
    $scope.$on('$destroy', function () { $scope.stopTimer(); });
}]);