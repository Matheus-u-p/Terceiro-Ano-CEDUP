package com.example.sorteio_353;

import android.os.Bundle;
import android.widget.Button;
import android.widget.EditText;
import android.widget.TextView;

import androidx.appcompat.app.AppCompatActivity;

public class MainActivity extends AppCompatActivity {

    private TextView textView;
    private TextView textView2;
    private TextView textView3;
    private TextView textView4;
    private EditText editText2;
    private Button button1;

    private int numeroSorteado;
    private int tentativas;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_main);

        // Ligando com os elementos da tela
        textView = findViewById(R.id.textView);
        textView2 = findViewById(R.id.textView2);
        textView3 = findViewById(R.id.textView3);
        textView4 = findViewById(R.id.textView4);
        editText2 = findViewById(R.id.editTextText2);
        button1 = findViewById(R.id.button1);

        tentativas = 0;
        numeroSorteado = (int) (Math.random() * 11);

        button1.setOnClickListener(v -> {
            String input = editText2.getText().toString();

            if (!input.isEmpty()) {
                int numdig = Integer.parseInt(input);
                tentativas++;

                if (numdig == numeroSorteado) {
                    if (tentativas == 1) {
                        textView2.setText("Tentativa 1: Você acertou!");
                    } else if (tentativas == 2) {
                        textView3.setText("Tentativa 2: Você acertou!");
                    } else {
                        textView4.setText("Tentativa 3: Você acertou!");
                    }

                    resetarJogo();
                } else {
                    if (tentativas == 1) {
                        textView2.setText("Tentativa 1: Você errou! Tente novamente.");
                    } else if (tentativas == 2) {
                        textView3.setText("Tentativa 2: Você errou! Tente novamente.");
                    } else if (tentativas == 3) {
                        textView4.setText("Tentativa 3: Você errou! O número era: " + numeroSorteado);
                        textView.setText("Tente outro número!");
                        editText2.setText("");
                        resetarJogo();
                    }
                }

            } else {
                textView2.setText("Digite um número válido.");
            }
        });
    }

    private void resetarJogo() {
        tentativas = 0;
        numeroSorteado = (int) (Math.random() * 11);
        editText2.setText("");
    }
}
