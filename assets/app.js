
let questions = [];
let currentAnswers = [];
let currentTopic = "";
const BASE_URL = "/ai_quiz_builder";

function escapeHtml(str){
    if(str === null || str === undefined) return "";
    return String(str)
        .replaceAll("&","&amp;")
        .replaceAll("<","&lt;")
        .replaceAll(">","&gt;")
        .replaceAll('"',"&quot;")
        .replaceAll("'","&#039;");
}

function setMessage(text, type){
    const el = document.getElementById("message");
    if(!el) return;
    el.style.display = text ? "block" : "none";
    el.classList.remove("error","ok");
    if(type) el.classList.add(type);
    el.textContent = text || "";
}

function setLoading(isLoading, text){
    const overlay = document.getElementById("loader");
    const loaderText = document.getElementById("loaderText");
    if(overlay) overlay.style.display = isLoading ? "flex" : "none";
    if(loaderText && text) loaderText.textContent = text;

    const generateBtn = document.getElementById("generateBtn");
    const submitBtn = document.getElementById("submitBtn");
    if(generateBtn) generateBtn.disabled = isLoading;
    if(submitBtn) submitBtn.disabled = isLoading || questions.length === 0;
}

async function generateQuiz(){
    const topic = document.getElementById("topic").value.trim();
    setMessage("", null);
    setLoading(true, "Generating quiz...");
    try{
        if(!topic){
            throw new Error("Please enter a topic.");
        }

        // Hide previous results while generating a new quiz.
        const resultsEl = document.getElementById("results");
        if(resultsEl) resultsEl.style.display = "none";
        document.getElementById("quiz").innerHTML = "";

        const res = await fetch(BASE_URL + "/generate-quiz",{
            method:"POST",
            headers:{"Content-Type":"application/json"},
            body:JSON.stringify({topic})
        });

        if(!res.ok){
            throw new Error("Quiz generation failed. HTTP " + res.status);
        }

        questions = await res.json();
        currentTopic = topic;
        renderQuiz();

        const submitBtn = document.getElementById("submitBtn");
        if(submitBtn) submitBtn.disabled = questions.length === 0;
        setMessage(questions.length ? "Quiz generated successfully." : "No quiz returned. Try again.", questions.length ? "ok" : "error");
    }catch(err){
        setMessage(err.message || "Unexpected error while generating quiz.", "error");
    }finally{
        setLoading(false);
    }
}

function renderQuiz(){

    let html="";

    questions.forEach((q,i)=>{
        const questionText = escapeHtml(q.question);
        html += `<div class="question"><h3>${questionText}</h3>`;

        for(let key in (q.options || {})){
            const optionText = escapeHtml(q.options[key]);
            html += `
            <label class="option">
            <input type="radio" name="q${i}" value="${escapeHtml(key)}">
            <span class="muted">${escapeHtml(key)}:</span> ${optionText}
            </label>`;
        }

        html += `</div>`;
    });

    document.getElementById("quiz").innerHTML=html;
    document.getElementById("quizMeta").textContent = currentTopic
        ? `Topic: ${currentTopic} | Questions: ${questions.length}`
        : `Questions: ${questions.length}`;
}

function renderResults(score, answers){
    const total = questions.length;
    let html = `
        <div class="resultsHeader">
            <div>
                <h3 style="margin:0 0 6px 0;">Your Results</h3>
                <div class="muted">Score: <span class="pill">${score} / ${total}</span></div>
            </div>
            <div class="muted">Correct answers + explanations below</div>
        </div>
    `;

    questions.forEach((q,i)=>{
        const selected = answers[i] ?? null;
        const correctKey = q.correctAnswer ?? "";
        const correctText = q.options ? (q.options[correctKey] ?? "") : "";

        const isCorrect = selected !== null && selected === correctKey;
        const yourTag = selected === null
            ? `<span class="tag wrong">Your answer: Not answered</span>`
            : (isCorrect
                ? `<span class="tag correct">Your answer: ${escapeHtml(selected)}: ${escapeHtml(q.options?.[selected] ?? "")}</span>`
                : `<span class="tag wrong">Your answer: ${escapeHtml(selected)}: ${escapeHtml(q.options?.[selected] ?? "")}</span>`
              );

        const correctTag = `<span class="tag correct">Correct answer: ${escapeHtml(correctKey)}: ${escapeHtml(correctText)}</span>`;
        const explanation = escapeHtml(q.explanation ?? "");

        html += `
            <div class="question">
                <h3>${escapeHtml(q.question)}</h3>
                <div class="answerRow">
                    ${yourTag}
                    ${correctTag}
                </div>
                <div style="white-space:pre-wrap;" class="muted">
                    <b style="color:#e8eefc;">Explanation:</b> ${explanation}
                </div>
            </div>
        `;
    });

    const resultsEl = document.getElementById("results");
    resultsEl.innerHTML = html;
    resultsEl.style.display = "block";
}

async function submitQuiz(){
    if(questions.length === 0){
        setMessage("Generate a quiz first.", "error");
        return;
    }

    currentAnswers = [];
    questions.forEach((q,i)=>{
        const selected=document.querySelector(`input[name="q${i}"]:checked`);
        currentAnswers[i]=selected ? selected.value : null;
    });

    const topic=document.getElementById("topic").value.trim();
    const payload = { questions, answers: currentAnswers, topic };

    setMessage("", null);
    setLoading(true, "Submitting your answers...");
    try{
        const res=await fetch(BASE_URL + "/submit-quiz",{
            method:"POST",
            headers:{"Content-Type":"application/json"},
            body:JSON.stringify(payload)
        });

        if(!res.ok){
            throw new Error("Submission failed. HTTP " + res.status);
        }

        const data=await res.json();
        const score = data.score ?? 0;
        renderResults(score, currentAnswers);
        setMessage("Submitted successfully.", "ok");
    }catch(err){
        setMessage(err.message || "Unexpected error while submitting quiz.", "error");
    }finally{
        setLoading(false);
    }
}

// Ensure inline onclick handlers can always find the functions.
window.generateQuiz = generateQuiz;
window.submitQuiz = submitQuiz;
