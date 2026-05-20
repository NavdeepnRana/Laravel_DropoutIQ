<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Student;
use App\Models\School;
use App\Models\Area;
use App\Models\StudentAiAnalysis;
use App\Models\ParentLetter;
use Carbon\Carbon;

class AiController extends Controller
{
    private function callGroq($prompt, $systemMessage = 'You are a helpful assistant.', $jsonFormat = true, $model = 'llama-3.3-70b-versatile')
    {
        $apiKey = env('GROQ_API_KEY');
        if (!$apiKey) {
            throw new \Exception('AI API Key not configured');
        }

        $payload = [
            'model' => $model,
            'messages' => [
                ['role' => 'system', 'content' => $systemMessage],
                ['role' => 'user', 'content' => $prompt]
            ],
            'temperature' => 0.2,
            'max_tokens' => 2048,
        ];

        if ($jsonFormat) {
            $payload['response_format'] = ['type' => 'json_object'];
        }

        $response = Http::withHeaders([
            'Authorization' => "Bearer $apiKey",
            'Content-Type' => 'application/json',
        ])->post('https://api.groq.com/openai/v1/chat/completions', $payload);

        if ($response->failed()) {
            throw new \Exception('AI Service error: ' . $response->body());
        }

        $result = $response->json()['choices'][0]['message']['content'];
        return $jsonFormat ? json_decode($result, true) : $result;
    }

    public function predictSchoolRisk(Request $request)
    {
        $schoolId = $request->input('school_id');
        $school = School::with('students')->find($schoolId);

        if (!$school) {
            return response()->json(['message' => 'School not found'], 404);
        }

        if ($school->ai_risk_prediction && $school->ai_prediction_date && Carbon::parse($school->ai_prediction_date)->isToday()) {
            return response()->json(['success' => true, 'data' => $school->ai_risk_prediction]);
        }

        // Aggregate data
        $totalStudents = $school->students->count();
        $avgAttendance = $school->students->avg('attendance_percentage');
        $avgMarks = $school->students->avg('marks_percentage');
        $dropoutCount = $school->students->where('status', 'dropout')->count();
        
        $casteBreakdown = $school->students->groupBy('caste')->map->count();

        $prompt = "Analyze this school's data and predict dropout risk for the next month.
        School: {$school->name}
        Total Students: {$totalStudents}
        Average Attendance: " . round($avgAttendance, 2) . "%
        Average Marks: " . round($avgMarks, 2) . "%
        Current Dropouts: {$dropoutCount}
        Caste Breakdown: " . json_encode($casteBreakdown) . "
        
        Respond ONLY with a JSON object containing:
        {
          \"likelihood\": \"Low|Medium|High\",
          \"at_risk_groups\": [\"group1\", \"group2\"],
          \"interventions\": [\"action1\", \"action2\", \"action3\"]
        }";

        try {
            $data = $this->callGroq($prompt, 'You are an educational data analyst.', true);
            try {
                $school->update([
                    'ai_risk_prediction' => $data,
                    'ai_prediction_date' => Carbon::now()->toDateString()
                ]);
            } catch (\Exception $e) { /* ignore missing columns */ }
            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function compareAreas(Request $request)
    {
        $area1Id = $request->input('area1_id');
        $area2Id = $request->input('area2_id');

        $area1 = Area::with('schools.students')->find($area1Id);
        $area2 = Area::with('schools.students')->find($area2Id);

        if (!$area1 || !$area2) {
            return response()->json(['message' => 'Areas not found'], 404);
        }

        $getStats = function($area) {
            $students = collect();
            foreach ($area->schools as $school) {
                $students = $students->merge($school->students);
            }
            return [
                'name' => $area->name,
                'total_schools' => $area->schools->count(),
                'total_students' => $students->count(),
                'dropouts' => $students->where('status', 'dropout')->count(),
                'dropout_rate' => $students->count() > 0 ? round(($students->where('status', 'dropout')->count() / $students->count()) * 100, 2) : 0,
                'avg_income' => $students->avg('family_income')
            ];
        };

        $stats1 = $getStats($area1);
        $stats2 = $getStats($area2);

        $prompt = "Compare these two education areas and explain: why one has higher dropout rates, what socioeconomic factors likely contribute based on the data, and what 3 actions would close the gap.
        Area 1: " . json_encode($stats1) . "
        Area 2: " . json_encode($stats2) . "
        
        Respond ONLY with a JSON object containing:
        {
          \"explanation\": \"String explaining the differences\",
          \"socioeconomic_factors\": \"String explaining factors\",
          \"recommended_actions\": [\"action1\", \"action2\", \"action3\"]
        }";

        try {
            $data = $this->callGroq($prompt, 'You are a regional education planner.', true);
            return response()->json([
                'success' => true, 
                'ai_analysis' => $data,
                'stats' => ['area1' => $stats1, 'area2' => $stats2]
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function explainStudentRisk(Request $request)
    {
        $student = Student::find($request->input('student_id'));
        if (!$student) return response()->json(['message' => 'Student not found'], 404);

        $prompt = "Based on this student's data, explain in simple language: (1) Why this student is at risk of dropping out, (2) What are the top 3 warning signs, (3) What specific actions should the teacher take in the next 30 days, (4) Should parents be contacted and what should be discussed.
        Data: " . $student->toJson() . "
        
        Respond ONLY with a JSON object containing:
        {
          \"why_at_risk\": \"string\",
          \"warning_signs\": [\"sign1\", \"sign2\", \"sign3\"],
          \"actions\": [\"action1\", \"action2\", \"action3\"],
          \"parent_contact\": \"string\"
        }";

        try {
            $data = $this->callGroq($prompt, 'You are a school counselor.', true);
            
            try {
                StudentAiAnalysis::create([
                    'student_id' => $student->id,
                    'analysis_text' => json_encode($data)
                ]);
            } catch (\Exception $e) { /* ignore */ }

            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function generateParentLetter(Request $request)
    {
        $student = Student::find($request->input('student_id'));
        if (!$student) return response()->json(['message' => 'Student not found'], 404);

        $prompt = "Write a short, formal but empathetic letter to the parents of {$student->name}. Reference their attendance ({$student->attendance_percentage}%) and marks ({$student->marks_percentage}%). Express concern without blaming and request a meeting.
        IMPORTANT: Keep each letter under 100 words.
        
        Respond ONLY with a JSON object containing:
        {
          \"letter_english\": \"Short english text\",
          \"letter_hindi\": \"Short hindi text\"
        }";

        try {
            $data = $this->callGroq($prompt, 'You are an empathetic school principal.', true, 'llama-3.1-8b-instant');
            
            try {
                ParentLetter::create([
                    'student_id' => $student->id,
                    'teacher_id' => $request->user() ? $request->user()->id : 1, // Fallback if no auth
                    'letter_english' => $data['letter_english'],
                    'letter_hindi' => $data['letter_hindi']
                ]);
            } catch (\Exception $e) { /* ignore */ }

            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function chatAssistant(Request $request)
    {
        $message = $request->input('message');
        
        // Session-based history
        $history = session()->get('ai_chat_history', []);
        
        // If clear requested
        if ($request->input('clear')) {
            session()->forget('ai_chat_history');
            return response()->json(['success' => true, 'message' => 'Chat cleared']);
        }

        // Get teacher's school data as context
        $user = $request->user();
        $schoolId = $user ? $user->school_id : 1; // Fallback
        $students = Student::where('school_id', $schoolId)->get();
        
        $context = "Context - School Students Data:\n" . $students->toJson() . "\n\nTeacher Question: " . $message;
        
        $messages = [
            ['role' => 'system', 'content' => 'You are a helpful teaching assistant AI. Answer questions based on the provided student data. Keep answers concise.']
        ];
        
        // Append history
        foreach ($history as $h) {
            $messages[] = ['role' => 'user', 'content' => $h['user']];
            $messages[] = ['role' => 'assistant', 'content' => $h['ai']];
        }
        
        $messages[] = ['role' => 'user', 'content' => $context];

        try {
            $apiKey = env('GROQ_API_KEY');
            $response = Http::withHeaders([
                'Authorization' => "Bearer $apiKey",
                'Content-Type' => 'application/json',
            ])->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'llama-3.1-8b-instant',
                'messages' => $messages,
                'temperature' => 0.3,
            ]);

            if ($response->failed()) throw new \Exception('Groq Error');
            
            $aiMsg = $response->json()['choices'][0]['message']['content'];
            
            // Save to history
            $history[] = ['user' => $message, 'ai' => $aiMsg];
            if (count($history) > 10) array_shift($history);
            session()->put('ai_chat_history', $history);

            return response()->json(['success' => true, 'reply' => $aiMsg]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function studentScorecard(Request $request)
    {
        $student = Student::find($request->input('student_id'));
        if (!$student) return response()->json(['message' => 'Student not found'], 404);

        if ($student->ai_risk_scorecard && $student->ai_scorecard_date && Carbon::parse($student->ai_scorecard_date)->diffInDays(Carbon::now()) < 7 && !$request->input('refresh')) {
            return response()->json(['success' => true, 'data' => $student->ai_risk_scorecard, 'date' => $student->ai_scorecard_date]);
        }

        $prompt = "Generate a structured risk scorecard for this student.
        Data: " . $student->toJson() . "
        
        Respond ONLY with a JSON object containing:
        {
          \"overall_score\": number (0-100),
          \"attendance_risk\": {\"score\": number (0-100), \"reason\": \"string\"},
          \"academic_risk\": {\"score\": number (0-100), \"reason\": \"string\"},
          \"socioeconomic_risk\": {\"score\": number (0-100), \"reason\": \"string based on family income and parent education\"},
          \"engagement_risk\": {\"score\": number (0-100), \"reason\": \"string\"},
          \"final_verdict\": \"string\",
          \"confidence_level\": \"Low|Medium|High\"
        }";

        try {
            $data = $this->callGroq($prompt, 'You are an objective student risk evaluator.', true);
            
            try {
                $student->update([
                    'ai_risk_scorecard' => $data,
                    'ai_scorecard_date' => Carbon::now()->toDateString()
                ]);
            } catch (\Exception $e) { /* ignore */ }

            return response()->json(['success' => true, 'data' => $data, 'date' => $student->ai_scorecard_date ?? Carbon::now()->toDateString()]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
