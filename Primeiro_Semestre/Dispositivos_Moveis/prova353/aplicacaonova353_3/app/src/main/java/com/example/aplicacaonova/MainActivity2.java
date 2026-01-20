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

    int imc;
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
                imc = num2/(num1*num1);

                if(imc<18.5) {
                    textView.setText("Abaixo do Peso, imc="+imc);
                }

                if(imc>=18.5 && imc<24.9) {
                    textView.setText("Peso Normal, imc="+imc);
                }

                if(imc>=25 && imc<=29.9) {
                    textView.setText("Sobrepeso, imc="+imc);
                }

                if(imc>=30 && imc<=39.9) {
                    textView.setText("Obesidade, imc="+imc);
                }

                if(imc>40) {
                    textView.setText("Obesidade Grave, imc="+imc);
                }

            }
        });
        }
    }
