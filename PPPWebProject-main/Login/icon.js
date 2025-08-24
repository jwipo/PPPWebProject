var changed = document.getElementById("btn");

// 아이콘을 클릭할 때마다 비밀번호 가시성을 변경하는 함수
changed.addEventListener('click', function clickTheIcon() {
    var passwd = document.getElementById('passwd');

    // 아이콘 텍스트가 "visibility"인 경우, 비밀번호를 보이도록 설정하고 아이콘 텍스트를 "visibility_off"로 변경
    if (changed.innerText == "visibility") {
        changed.innerText = "visibility_off";
        passwd.type = "text";
    } else {
        // 아이콘 텍스트가 "visibility"가 아닌 경우, 비밀번호를 숨기도록 설정하고 아이콘 텍스트를 "visibility"로 변경
        changed.innerText = "visibility";
        passwd.type = "password";
    }
});

// 서버로 계정 및 비밀번호를 전송하는 함수
function accountAndPasswordCheck() {
    var toServer = document.getElementById('byServer');

    // 서버로 전송
    toServer.submit();
}
