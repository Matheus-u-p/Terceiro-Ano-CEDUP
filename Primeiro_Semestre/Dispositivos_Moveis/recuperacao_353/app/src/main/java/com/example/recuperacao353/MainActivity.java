package com.example.recuperacao353;


import android.os.Bundle;
import android.view.View;
import android.widget.Button;
import android.widget.TextView;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import java.util.Random;

public class MainActivity extends AppCompatActivity {

    TextView textComputadorEscolha, textResultado, textPlacarComputador, textPlacarUsuario, textResultadoFinal;
    Button button1, button2, buttonJogarNovamente;

    int placarUsuario = 0;
    int placarComputador = 0;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_main);

        textComputadorEscolha = findViewById(R.id.textComputadorEscolha);
        textResultado = findViewById(R.id.textResultado);
        textPlacarComputador = findViewById(R.id.textPlacarComputador);
        textPlacarUsuario = findViewById(R.id.textPlacarUsuario);
        textResultadoFinal = findViewById(R.id.textResultadoFinal);

        button1 = findViewById(R.id.button1);
        button2 = findViewById(R.id.button2);
        buttonJogarNovamente = findViewById(R.id.buttonJogarNovamente);

        button1.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {

                int escolhaUsuario = 1;
                int escolhaComputador = new Random().nextInt(2) + 1;
                textComputadorEscolha.setText("Computador escolheu: " + escolhaComputador);

                if (escolhaUsuario == escolhaComputador) {
                    placarUsuario++;
                    textResultado.setText("Você venceu esta rodada!");
                } else {
                    placarComputador++;
                    textResultado.setText("Você perdeu esta rodada!");
                }
                textPlacarComputador.setText("Computador: " + placarComputador);
                textPlacarUsuario.setText("Usuário: " + placarUsuario);

                if (placarUsuario == 3 || placarComputador == 3) {
                    if (placarUsuario == 3) {
                        textResultadoFinal.setText("Parabéns, você ganhou!");
                    } else {
                        textResultadoFinal.setText("Computador venceu o jogo.");
                    }
                    buttonJogarNovamente.setEnabled(true);
                    button1.setEnabled(false);
                    button2.setEnabled(false);
                }

                }});

        button2.setOnClickListener(new View.OnClickListener() {
                @Override
                public void onClick(View v) {

                    int escolhaUsuario = 2;
                    int escolhaComputador = new Random().nextInt(2) + 1;
                    textComputadorEscolha.setText("Computador escolheu: " + escolhaComputador);

                    if (escolhaUsuario == escolhaComputador) {
                        placarUsuario++;
                        textResultado.setText("Você venceu esta rodada!");
                    } else {
                        placarComputador++;
                        textResultado.setText("Você perdeu esta rodada!");
                    }
                    textPlacarComputador.setText("Computador: " + placarComputador);
                    textPlacarUsuario.setText("Usuário: " + placarUsuario);

                    if (placarUsuario == 3 || placarComputador == 3) {
                        if (placarUsuario == 3) {
                            textResultadoFinal.setText("Parabéns, você ganhou!");
                        } else {
                            textResultadoFinal.setText("Computador venceu o jogo.");
                        }
                        buttonJogarNovamente.setEnabled(true);
                        button1.setEnabled(false);
                        button2.setEnabled(false);
                    }

                }

        });

        buttonJogarNovamente.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View view) {
                placarUsuario = 0;
                placarComputador = 0;

                textComputadorEscolha.setText("Computador:");
                textResultado.setText("Vencedor:");
                textResultadoFinal.setText("Vencedor Jogo:");
                textPlacarComputador.setText("Computador: 0");
                textPlacarUsuario.setText("Usuário: 0");

                button1.setEnabled(true);
                button2.setEnabled(true);
                buttonJogarNovamente.setEnabled(false);
            }
        });
    }
}