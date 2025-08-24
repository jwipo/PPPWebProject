var changed = document.getElementById("submit");

// 클릭 이벤트 리스너 추가
changed.addEventListener('click', function clickTheIcon() {
    var check1 = document.getElementById('first');
    var check2 = document.getElementById('second');
    var check3 = document.getElementById('third');

    // 모든 약관에 동의했는지 확인
    if (!check1.checked || !check2.checked || !check3.checked) {
        alert('모든 약관에 동의해야 합니다!');
        return;
    }

    // 다음 페이지로 이동
    location.href = 'joinmembership2.html';
});
