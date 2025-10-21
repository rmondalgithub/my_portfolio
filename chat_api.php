<?php
// Ensure JSON response
header('Content-Type: application/json');

// Read request body (JSON input)
$body = json_decode(file_get_contents('php://input'), true);
$message = trim($body['message'] ?? '');

// If message is empty
if (!$message) {
  echo json_encode(['reply' => 'Please type something!']);
  exit;
}

// A few static FAQ-based responses

$faq = $faq = [
  ' who are name'       => 'My name is Rakib Mondal, a web developer and AI enthusiast.',
  'about '       => 'I am a fresher in Information Technology from Maulana Abul Kalam Azad University of Technology (MAKAUT).',
  'college'         => 'I studied Information Technology at Maulana Abul Kalam Azad University of Technology (MAKAUT).',
  'graduation'      => 'I completed my B.Sc. in Information Technology from MAKAUT.',
  'higher secondary'=> 'I scored 78% in Higher Secondary (HS) examination from Barajaguli Gopal Academy.',
  'madhyamik'       => 'I scored 74% in Madhyamik (10th standard) examination from Barajaguli Gopal Academy.',
  'skills'          => 'I have learned PHP, JavaScript, HTML, CSS, Python, SQL, Flutter.',
  'projects'        => 'Some of my key projects are: AI Chatbot, Resume Analyzer, Career Predictor using Machine Learning, Weather App, and Phone OTP verification system.',
  'hobbies'         => 'I enjoy coding, exploring AI/ML, web development, reading tech blogs, and problem-solving.',
  'career goal'     => 'My career goal is to grow as a software developer or data analyst, and contribute to innovative projects in the IT field.'
];

// Greetings responses
$greetings = [
  'hi'     => 'Hi there! How can I help you?',
  'hello'  => 'Hello! Feel free to ask me anything about my portfolio.',
  'hey'    => 'Hey! How are you doing?',
  'bye'    => 'Goodbye! Have a great day!'
];

// First check greetings
foreach ($greetings as $greet => $reply) {
  if (stripos($message, $greet) !== false) {
    echo json_encode(['reply' => $reply]);
    exit;
  }
}

// Then check FAQs
$bestMatch = null;
$highestSimilarity = 0;

foreach ($faq as $q => $ans) {
  similar_text($message, $q, $percent); // কত % মিললো তা বের করবে
  if ($percent > $highestSimilarity) {
    $highestSimilarity = $percent;
    $bestMatch = $ans;
  }
}

// যদি similarity 40% এর বেশি হয় তাহলে উত্তর দিবে
if ($highestSimilarity > 40) {
  echo json_encode(['reply' => $bestMatch]);
} else {
  echo json_encode(['reply' => 'Sorry, I could not understand that — could you please clarify?']);
}

?>
