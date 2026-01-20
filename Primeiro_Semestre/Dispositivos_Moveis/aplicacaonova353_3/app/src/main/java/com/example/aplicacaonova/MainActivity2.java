package com.example.aplicacaonova;

import android.annotation.SuppressLint;
import android.os.Bundle;
import android.text.Editable;
import android.text.TextWatcher;
import android.view.View;
import android.widget.Button;
import android.widget.EditText;
import android.widget.TextView;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

public class MainActivity2 extends AppCompatActivity {

    private TextView textView;
    private Button button;
    private EditText editText3;
    private EditText editText4;

    int soma;
    int num1;
    int num2;

    @SuppressLint("MissingInflatedId")
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_main2);

        textView = findViewById(R.id.textView2);
        editText3 = findViewById(R.id.editText3);
        editText4 = findViewById(R.id.editText4);
        button = findViewById(R.id.button2);

        // Monitora mudanças nos EditText para ativar o botão
        TextWatcher inputWatcher = new TextWatcher() {
            @Override
            public void afterTextChanged(Editable s) {
                String num1 = editText3.getText().toString();
                String num2 = editText4.getText().toString();
                button.setEnabled(!num1.isEmpty() && !num2.isEmpty());
            }

            @Override
            public void beforeTextChanged(CharSequence s, int start, int count, int after) {}

            @Override
            public void onTextChanged(CharSequence s, int start, int before, int count) {}
        };

        editText3.addTextChangedListener(inputWatcher);
        editText4.addTextChangedListener(inputWatcher);     

        button.setOnClickListener(new View.OnClickListener() {

            @Override
            public void onClick(View v) {

                num1 = Integer.parseInt(editText3.getText().toString());
                num2 = Integer.parseInt(editText4.getText().toString());
                soma = num1 + num2;
                textView.setText("Soma: " + soma);

            }
        });
        }
    }
