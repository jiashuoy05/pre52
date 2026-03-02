const app = angular.module('myApp', []);
app.controller('myCtrl', ['$scope', "$http", "$window", "$timeout", "$filter", ($, $http, $window, $timeout, $filter) => {
    $.server = "../server";
    $.api = "../server/api.php";
    $.cha_drag = [];
    $.cha_drop = [];
    $.users = [];
    $.new_user = {};
    $.cur_user = {};
    $.search = "";
    $.todos = [];
    $.new_todo = {};
    $.cur_todo = {};
    $.date = new Date();
    $.infos = {};
    $.login = () => {
        $http.post(`${$.server}/login.php`, {
            acc: $.acc,
            pwd: $.pwd,
            cha: $.cha_drop.join("")
        }).then((res) => {
            $.infos = res.data;
            if ($.infos.isLogin) {
                $timeout(() => {
                    $window.location.href = $.infos.loc;
                }, 1000);
            } else {
                $window.location.href = $.infos.loc;
            }
        })
    }
    $.logout = () => {
        $window.location.href = `${$.server}/logout.php`;
    }
    $.get_cha = () => {
        $.cha_drag = null;
        $http.get(`${$.server}/cha_gen.php`).then((res) => {
            $.cha_drag = [0, 1, 2, 3];
        });
    }
    $.get_cha();
    $.init = () => {
        $http.get(`${$.api}?action=get_session`).then((res) => {
            $.infos = res.data;
        })
    }
    $.init();
    $.viewlog = () => {
        $http.get(`${$.api}?action=viewlog`).then((res) => {
            $.users = res.data;
        })
    }
    $.modal = (modal, state) => {
        angular.element("#" + modal).modal(state);
    }
    $.search_todos = (col, val, order) => {
        $http.post(`${$.api}?action=search_todos`, {
            col: col,
            val: val,
            order: order,
            date: $.date
        }).then((res) => {
            $.todos = res.data;
        })
    }
    $.order_todos = (col, order) => {
        $http.post(`${$.api}?action=order_todos`, {
            col: col,
            order: order,
            date: $.date
        }).then((res) => {
            $.todos = res.data;
        })
    }
    $.get_todos = () => {
        $.new_todo = {};
        $.cur_todo = {};
        $http.post(`${$.api}?action=get_todos`, { date: $.date })
            .then((res) => {
                $.todos = res.data;
                if ($.todos.length > 0) {
                    $.todos.forEach((todo) => {
                        todo.selected = false;
                    });
                }
            })
    }
    $.insert_todo = () => {
        $.modal('insert_todo', 'hide');
        $http.post(`${$.api}?action=insert_todo`, { ...$.new_todo, date: $.date })
            .then((res) => {
                $.new_todo = {};
                $.get_todos();
            })
    }
    $.update_todo = () => {
        $.modal('update_todo', 'hide');
        $http.post(`${$.api}?action=update_todo`, $.cur_todo)
            .then((res) => {
                $.cur_todo = {};
                $.get_todos();
            })
    }
    $.delete_todo = () => {
        $.modal('delete_todo', 'hide');
        $http.post(`${$.api}?action=delete_todo`, $.cur_todo)
            .then((res) => {
                $.cur_todo = {};
                $.get_todos();
            })
    }
    $.select_todo = (cur_todo) => {
        cur_todo.selected = !cur_todo.selected;
        $.cur_todo = angular.copy(cur_todo);
    }
    $.search_users = () => {
        $http.post(`${$.api}?action=search_users`, {
            search: $.search
        }).then((res) => {
            $.users = res.data;
        })
    }
    $.order_users = (column, order) => {
        $.column = column;
        $.reverse = order;
    }
    $.get_users = () => {
        $http.get(`${$.api}?action=get_users`)
            .then((res) => {
                $.users = res.data;
            })
    }
    $.insert_user = () => {
        $.modal('insert_user', 'hide');
        $http.post(`${$.api}?action=insert_user`, $.new_user)
            .then((res) => {
                $.new_user = {};
                $.get_users();
            })
    }
    $.update_user = () => {
        $.modal('update_user', 'hide');
        $http.post(`${$.api}?action=update_user`, $.cur_user)
            .then((res) => {
                $.cur_user = {};
                $.get_users();
            })
    }
    $.delete_user = () => {
        $.modal('delete_user', 'hide');
        $http.post(`${$.api}?action=delete_user`, $.cur_user)
            .then((res) => {
                $.cur_user = {};
                $.get_users();
            })
    }
    $.select_user = (modal, cur_user) => {
        $.modal(modal, 'show');
        $.cur_user = angular.copy(cur_user);
    }
}]);
app.directive('chadrag', () => {
    return {
        restrict: "A",
        require: "ngModel",
        link: function (scope, element, attrs, model) {
            element.draggable({
                helper: 'clone',
                drag: function (e, ui) {
                    ui.helper.data("modelValue", model.$modelValue);
                }
            })
        }
    }
})
app.directive('chadrop', () => {
    return {
        restrict: "A",
        require: "ngModel",
        link: function (scope, element, attrs, model) {
            element.droppable({
                drop: function (e, ui) {
                    scope.cha_drop[model.$modelValue] =
                        ui.helper.data("modelValue");
                    scope.$apply();
                }
            })
        }
    }
})
app.directive('tododrag', () => {
    return {
        restrict: "A",
        require: "ngModel",
        link: function (scope, element, attrs, model) {
            element.draggable({
                revert: true,
                drag: function (e, ui) {
                    ui.helper.data("modelValue", model.$modelValue);
                }
            })
        }
    }
})
app.directive('tododrop', ($http) => {
    return {
        restrict: "A",
        require: "ngModel",
        link: function (scope, element, attrs, model) {
            element.droppable({
                hoverClass: 'ui-state-hover',
                drop: async function (e, ui) {
                    todo = ui.helper.data("modelValue");
                    todo.start = model.$modelValue;
                    todo.end = todo.start + todo.dur;
                    if (todo.end >= 24) {
                        todo.end = 24;
                        todo.start = 24 - todo.dur;
                    }
                    await $http.post(`${scope.api}?action=update_todo`, todo);
                    scope.$apply();
                }
            })
        }
    }
})