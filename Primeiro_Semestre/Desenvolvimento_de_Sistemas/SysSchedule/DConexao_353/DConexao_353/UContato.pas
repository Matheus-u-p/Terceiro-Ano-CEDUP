unit UContato;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs,
  FMX.ListView.Types, FMX.ListView.Appearances, FMX.ListView.Adapters.Base,
  Data.Bind.Controls, FMX.Layouts, Fmx.Bind.Navigator, FMX.ListView,
  FMX.StdCtrls, FMX.DateTimeCtrls, FMX.Edit, FMX.ExtCtrls,
  FMX.Controls.Presentation, db, Data.Bind.Components, Data.Bind.DBScope,
  System.Rtti, System.Bindings.Outputs, Fmx.Bind.Editors, Data.Bind.EngExt,
  Fmx.Bind.DBEngExt;

type
  TfContato = class(TForm)
    Panel1: TPanel;
    Panel4: TPanel;
    ButtonFist: TImageViewer;
    ButtonPrior: TImageViewer;
    ButtonNext: TImageViewer;
    ButtonLast: TImageViewer;
    ImageViewer5: TImageViewer;
    Panel5: TPanel;
    ImageViewer6: TImageViewer;
    ImageViewer7: TImageViewer;
    ImageViewer8: TImageViewer;
    ImageViewer9: TImageViewer;
    ImageViewer10: TImageViewer;
    ImageViewer11: TImageViewer;
    ImageViewer12: TImageViewer;
    edtNome: TEdit;
    EdtTelefone: TEdit;
    edtEmail: TEdit;
    edtEndereco: TEdit;
    edtDescricao: TEdit;
    Panel2: TPanel;
    Label1: TLabel;
    Label3: TLabel;
    Label4: TLabel;
    Label5: TLabel;
    Label6: TLabel;
    Label2: TLabel;
    ListView1: TListView;
    Label10: TLabel;
    BindNavigator1: TBindNavigator;
    dedtDataCriacao: TDateEdit;
    dedtDataAniversario: TDateEdit;
    Label7: TLabel;
    Label8: TLabel;
    BindSourceDB1: TBindSourceDB;
    BindSourceDB2: TBindSourceDB;
    BindingsList1: TBindingsList;
    LinkControlToField1: TLinkControlToField;
    LinkControlToField2: TLinkControlToField;
    LinkControlToField3: TLinkControlToField;
    LinkControlToField4: TLinkControlToField;
    LinkControlToField5: TLinkControlToField;
    LinkControlToField6: TLinkControlToField;
    LinkControlToField7: TLinkControlToField;
    edtCod: TEdit;
    LinkControlToField8: TLinkControlToField;
    procedure ButtonFistClick(Sender: TObject);
    procedure ImageViewer6Click(Sender: TObject);
    procedure ButtonPriorClick(Sender: TObject);
    procedure ButtonNextClick(Sender: TObject);
    procedure ButtonLastClick(Sender: TObject);
    procedure ImageViewer7Click(Sender: TObject);
    procedure ImageViewer8Click(Sender: TObject);
    procedure ImageViewer9Click(Sender: TObject);
    procedure ImageViewer10Click(Sender: TObject);
    procedure ImageViewer11Click(Sender: TObject);
    procedure ImageViewer12Click(Sender: TObject);
  private
    { Private declarations }
  public
    { Public declarations }
  end;

var
  fContato: TfContato;

implementation

{$R *.fmx}

uses UModulo;

procedure TfContato.ButtonFistClick(Sender: TObject);
begin
  // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.modulo.uqContatos.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
          umodulo.modulo.uqContatos.First;
end;

procedure TfContato.ButtonLastClick(Sender: TObject);
begin
       // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.modulo.uqContatos.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
         umodulo.modulo.uqContatos.Last;
end;

procedure TfContato.ButtonNextClick(Sender: TObject);
begin
        // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.modulo.uqContatos.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
          umodulo.modulo.uqContatos.Next;
end;

procedure TfContato.ButtonPriorClick(Sender: TObject);
begin
        // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.modulo.uqContatos.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
          umodulo.modulo.uqContatos.Prior;
end;

procedure TfContato.ImageViewer10Click(Sender: TObject);
begin
         ShowMessage ('Atividades canceladas!');
          umodulo.modulo.uqContatos.Cancel;
end;

procedure TfContato.ImageViewer11Click(Sender: TObject);
begin
          // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.Modulo.uqContatos.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
          umodulo.modulo.uqContatos.Refresh;
end;

procedure TfContato.ImageViewer12Click(Sender: TObject);
begin
         // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.Modulo.uqContatos.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
                  close;
end;

procedure TfContato.ImageViewer6Click(Sender: TObject);
begin
         // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.Modulo.uqContatos.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
          umodulo.modulo.uqContatos.Insert;
end;

procedure TfContato.ImageViewer7Click(Sender: TObject);
begin
 // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.Modulo.uqContatos.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!' + CHR(13)+
                                 'Cancele, antes de Deletar');
                  End;
                    Exit;

          // Perguntar antes
          if MessageDlg('Deletar Registro?',
                         TmsgDlgType.MTConfirmation,
                         [TMsgDlgBtn.MBYes, TMsgDlgBtn.MBNO],0)
                         = MRYes
             Then Begin
                    umodulo.Modulo.uqContatos.Delete;   // Excluindo registro
                    ShowMessage ('Excluído com Sucesso!');
             End
             Else ShowMessage ('Não Excluído!')

end;

procedure TfContato.ImageViewer8Click(Sender: TObject);
begin
         // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.Modulo.uqContatos.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
          umodulo.Modulo.uqContatos.Edit;
end;

procedure TfContato.ImageViewer9Click(Sender: TObject);
begin
         { Criticas antes de salvar
            - Verificar se todas as informações estão presentes
          }
          // Verificar se a tabela está em Inserção ou Edição
          If (umodulo.Modulo.uqContatos.State) in [dsInsert, dsEdit]
             Then Begin
                    umodulo.Modulo.uqContatos.Post; // metodo para gravar
                    ShowMessage ('Dados gravados com sucesso!');
                    Exit;
                  End;
          ShowMessage ('Tabela não está em Edição ou Inserção!'
                        + CHR(13)+
                       'Gravação Cancelada!');
end;

end.
