@extends('layouts.app')
@section('title', 'Calculator - GMCA Portal')
@section('header_title', 'Calculator')

@section('extra_css')
    .calc-wrapper { display: flex; justify-content: center; align-items: center; padding: 25px 0; }
    .calculator { background-color: #383434; border-radius: 15px; box-shadow: 0 15px 30px rgba(0,0,0,0.4); width: 340px; padding: 20px; }
    .result { width: 100%; box-sizing: border-box; height: 65px; margin-bottom: 15px; font-weight: bold; font-size: 2.2rem; text-align: right; padding: 5px 12px; border: 2px solid #ccc; border-radius: 6px; background-color: #669e57; color: #111; }
    .buttons { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
    .calc-btn { height: 52px; font-size: 1.4rem; font-weight: bold; border: none; border-radius: 6px; cursor: pointer; background-color: #f0f0f0; color: #222; }
    .btn-op { background-color: #ff7300; color: white; }
    .btn-equal { background-color: #4caf50; color: white; grid-column: span 2; }
@endsection

@section('content')
<tr valign="top" height="480px">
    <td colspan="3" style="padding: 30px 20px;" align="center">
        <h2>Interactive Web Calculator</h2>
        <div class="calc-wrapper">
            <div class="calculator">
                <input type="text" id="result" class="result" readonly>
                <div class="buttons">
                    <button class="calc-btn" onclick="clearResult()">C</button>
                    <button class="calc-btn" onclick="deleteLast()">DEL</button>
                    <button class="calc-btn" onclick="appendValue('%')">%</button>
                    <button class="calc-btn btn-op" onclick="appendValue('/')">/</button>
                    <button class="calc-btn" onclick="appendValue('7')">7</button>
                    <button class="calc-btn" onclick="appendValue('8')">8</button>
                    <button class="calc-btn" onclick="appendValue('9')">9</button>
                    <button class="calc-btn btn-op" onclick="appendValue('*')">&times;</button>
                    <button class="calc-btn" onclick="appendValue('4')">4</button>
                    <button class="calc-btn" onclick="appendValue('5')">5</button>
                    <button class="calc-btn" onclick="appendValue('6')">6</button>
                    <button class="calc-btn btn-op" onclick="appendValue('-')">-</button>
                    <button class="calc-btn" onclick="appendValue('1')">1</button>
                    <button class="calc-btn" onclick="appendValue('2')">2</button>
                    <button class="calc-btn" onclick="appendValue('3')">3</button>
                    <button class="calc-btn btn-op" onclick="appendValue('+')">+</button>
                    <button class="calc-btn" onclick="appendValue('0')">0</button>
                    <button class="calc-btn" onclick="appendValue('.')">.</button>
                    <button class="calc-btn btn-equal" onclick="calculateResult()">=</button>
                </div>
            </div>
        </div>
    </td>
</tr>
@endsection

@section('body_scripts')
<script>
const resultField = document.getElementById('result');
function appendValue(v) { if (resultField.value === 'Error') resultField.value = ''; resultField.value += v; }
function clearResult() { resultField.value = ''; }
function deleteLast() { resultField.value = resultField.value === 'Error' ? '' : resultField.value.slice(0, -1); }
function calculateResult() {
    try {
        if (!resultField.value.trim()) return;
        resultField.value = /^[0-9+\-*/. %]+$/.test(resultField.value) ? Function('"use strict"; return (' + resultField.value + ')')() : 'Error';
    } catch (e) { resultField.value = 'Error'; }
}
window.addEventListener('keydown', function(e) {
    if (/^[0-9+\-*/.%]$/.test(e.key)) appendValue(e.key);
    else if (e.key === 'Enter' || e.key === '=') { e.preventDefault(); calculateResult(); }
    else if (e.key === 'Backspace') { e.preventDefault(); deleteLast(); }
    else if (e.key === 'Escape' || e.key.toLowerCase() === 'c') clearResult();
});
</script>
@endsection