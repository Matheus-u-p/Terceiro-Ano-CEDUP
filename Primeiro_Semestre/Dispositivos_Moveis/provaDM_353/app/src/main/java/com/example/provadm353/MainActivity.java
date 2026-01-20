package com.example.provadm353;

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

public class MainActivity extends AppCompatActivity {
    private TextView textView;
    private Button button;
    private EditText editText3;
    private EditText editText4;

    @SuppressLint("MissingInflatedId")
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_main);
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
        button.setOnClickListener(new View.OnClickListener(){
            @Override
            public void onClick(View v) {
                double altura = Double.parseDouble(editText3.getText().toString()) / 100.0;
                double peso = Double.parseDouble(editText4.getText().toString());
                double imc = peso / (altura * altura);

                if(imc < 18.5) {
                    textView.setText(String.format("Abaixo do Peso, IMC = %.2f", imc));
                } else if(imc < 24.9) {
                    textView.setText(String.format("Peso Normal, IMC = %.2f", imc));
                } else if(imc <= 29.9) {
                    textView.setText(String.format("Sobrepeso, IMC = %.2f", imc));
                } else if(imc <= 39.9) {
                    textView.setText(String.format("Obesidade, IMC = %.2f", imc));
                } else {
                    textView.setText(String.format("Obesidade Grave, IMC = %.2f", imc));
                }
            }
        });

    }
}